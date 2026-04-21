"""
Deploy script: sube solo los archivos nuevos/modificados del sistema modular.
Excluye .env, archivos de configuracion sensibles, scripts y git.
"""
import os
import ftplib
import sys

FTP_HOST = 'domplacampo.com'
FTP_USER = 'ftp_insumos@domplacampo.com'
FTP_PASS = 'j0z^,R;}Z8ej'

# Archivos y carpetas a EXCLUIR siempre
EXCLUDE_NAMES = {
    '.git', '.env', '.env.example', 'Documentacion',
    'deploy.py', 'deploy_modules.py', 'check_remote.py',
    'implementation_plan.md', 'memory',
    'clean_htaccess.ps1', 'get_pwd.ps1', 'list_all.ps1',
    'list_public.ps1', 'list_public_html.ps1', 'list_remote.ps1',
    'read_root_htaccess.ps1', 'restore_htaccess.ps1', 'simple_list.ps1',
    'test_root.ps1', 'test.txt', 'test_htaccess.htaccess',
    'empty.htaccess', 'root_test.php', 'index.html',
    '.claude', 'node_modules',
}

def ensure_dir(ftp, remote_path):
    parts = [p for p in remote_path.split('/') if p and p != '.']
    current = ''
    for part in parts:
        current = (current + '/' + part).lstrip('/')
        try:
            ftp.mkd(current)
        except Exception:
            pass  # ya existe

def upload_file(ftp, local_path, remote_path):
    ensure_dir(ftp, os.path.dirname(remote_path))
    with open(local_path, 'rb') as f:
        try:
            ftp.storbinary(f'STOR {remote_path}', f)
            print(f'  OK  {remote_path}')
        except Exception as e:
            print(f'  ERR {remote_path}: {e}')

def upload_tree(ftp, local_base, remote_base):
    for root, dirs, files in os.walk(local_base):
        # Filtrar directorios excluidos
        dirs[:] = [d for d in dirs if d not in EXCLUDE_NAMES]
        for fname in files:
            if fname in EXCLUDE_NAMES:
                continue
            local_path = os.path.join(root, fname)
            rel = os.path.relpath(local_path, local_base).replace('\\', '/')
            remote_path = (remote_base + '/' + rel).lstrip('/')
            upload_file(ftp, local_path, remote_path)

def main():
    base = os.path.dirname(os.path.abspath(__file__))
    print(f'Conectando a {FTP_HOST}...')
    ftp = ftplib.FTP(FTP_HOST)
    ftp.login(FTP_USER, FTP_PASS)
    ftp.set_pasv(True)
    print('Login OK. Directorio remoto:', ftp.pwd())

    # 1. public/index.php (router actualizado)
    print('\n[1/3] Subiendo public/index.php...')
    upload_file(ftp, os.path.join(base, 'public', 'index.php'), 'public/index.php')

    # 2. app/ completo (controllers, models, views, helpers)
    print('\n[2/3] Subiendo app/ ...')
    upload_tree(ftp, os.path.join(base, 'app'), 'app')

    # 3. config/ (por si hay cambios)
    print('\n[3/3] Subiendo config/ ...')
    upload_tree(ftp, os.path.join(base, 'config'), 'config')

    ftp.quit()
    print('\nDeploy completado.')

if __name__ == '__main__':
    main()
