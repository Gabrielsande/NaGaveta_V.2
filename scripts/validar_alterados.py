#!/usr/bin/env python3
"""Valida somente arquivos adicionados/modificados no intervalo Git informado."""
import subprocess
import sys
from pathlib import Path

try:
    import tinycss2
    from PIL import Image
except ImportError as exc:
    print(f"Dependência ausente: {exc}", file=sys.stderr)
    sys.exit(2)

ROOT = Path.cwd()
IMAGE_EXTS = {".png", ".jpg", ".jpeg", ".gif", ".webp", ".bmp", ".ico"}

def run(cmd):
    return subprocess.run(cmd, text=True, capture_output=True)

def changed_files(base, head):
    result = run(["git", "diff", "--name-only", "--diff-filter=AMR", base, head, "--"])
    if result.returncode:
        raise RuntimeError(result.stderr.strip() or "Não foi possível obter arquivos alterados do Git.")
    return [Path(line) for line in result.stdout.splitlines() if line.strip()]

def validate_php(path):
    result = run(["php", "-l", str(path)])
    if result.returncode:
        return result.stdout.strip() + "\n" + result.stderr.strip()
    return None

def validate_css(path):
    text = path.read_text(encoding="utf-8-sig")
    rules, encoding = tinycss2.parse_stylesheet(text, skip_comments=True, skip_whitespace=True), None
    errors = [x for x in rules if x.type == "error"]
    if errors:
        return "; ".join(f"linha {e.source_line}, coluna {e.source_column}: {e.message}" for e in errors)
    # Também procura erros dentro das declarações de cada regra.
    for rule in rules:
        if rule.type == "qualified-rule":
            declarations = tinycss2.parse_declaration_list(rule.content, skip_comments=True, skip_whitespace=True)
            nested_errors = [x for x in declarations if x.type == "error"]
            if nested_errors:
                return "; ".join(f"linha {e.source_line}, coluna {e.source_column}: {e.message}" for e in nested_errors)
    return None

def validate_sql(path):
    result = run(["sqlfluff", "parse", "--dialect", "mysql", str(path)])
    if result.returncode:
        output = (result.stdout + "\n" + result.stderr).strip()
        return output[-5000:] or "SQL não pôde ser analisado."
    return None

def validate_image(path):
    try:
        with Image.open(path) as img:
            img.verify()
        return None
    except Exception as exc:
        return f"imagem inválida ou corrompida: {exc}"

def main():
    if len(sys.argv) != 3:
        print("Uso: validar_alterados.py <commit-base> <commit-final>")
        return 2

    try:
        files = changed_files(sys.argv[1], sys.argv[2])
    except Exception as exc:
        print(f"ERRO: {exc}", file=sys.stderr)
        return 2

    if not files:
        print("Nenhum arquivo novo ou modificado neste envio.")
        return 0

    print(f"Arquivos adicionados/modificados encontrados: {len(files)}")
    failures = []
    checked = 0

    for path in files:
        if not path.is_file():
            continue
        ext = path.suffix.lower()
        try:
            error = None
            if ext == ".php":
                checked += 1
                error = validate_php(path)
            elif ext == ".css":
                checked += 1
                error = validate_css(path)
            elif ext == ".sql":
                checked += 1
                error = validate_sql(path)
            elif ext in IMAGE_EXTS:
                checked += 1
                error = validate_image(path)
            else:
                continue

            if error:
                failures.append((path, error))
                print(f"::error file={path}::{error.splitlines()[0][:500]}")
                print(f"ERRO: {path}\n{error}\n")
            else:
                print(f"OK: {path}")

        except UnicodeDecodeError as exc:
            failures.append((path, f"arquivo não está em UTF-8: {exc}"))
            print(f"::error file={path}::Arquivo não está em UTF-8")
        except Exception as exc:
            failures.append((path, str(exc)))
            print(f"::error file={path}::{exc}")

    print(f"\nResumo: {checked} arquivo(s) verificado(s), {len(failures)} com erro.")
    if failures:
        print("A validação falhou. Corrija os erros indicados acima.")
        return 1
    print("Validação concluída sem erros nos tipos suportados.")
    return 0

if __name__ == "__main__":
    raise SystemExit(main())
