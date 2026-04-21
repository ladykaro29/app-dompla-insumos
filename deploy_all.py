import os
import ftplib
import sys

FTP_HOST = 'domplacampo.com'
FTP_USER = 'ftp_insumos@domplacampo.com'
FTP_PASS = 'j0z^,R;}Z8ej'

EXCLUDE_NAMES = {
    '.git', '.env.example', 'Documentacion',
    'deploy.py', 'deploy_modules.py', 'deploy_all.py', 'check_remote.py',
    'implementation_plan.md', 'memory', '.claude', 'node_modules',
}

def ensure_dir(ftp, remote_path):
    parts = [p for p in remote_path.split('/') if p and p != '.']
    current = ''
    for part in parts:
        current = (current + '/' + part).lstrip('/')
        try:
            ftp.mkd(current)
        except:
            pass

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
        dirs[:] = [d for d in dirs if d not in EXCLUDE_NAMES]
        for fname in files:
            if fname in EXCLUDE_NAMES:
                continue
            local_path = os.path.join(root, fname)
            rel = os.path.relpath(local_path, local_base).replace('\\', '/')
            remote_path = (remote_base + '/' + rel).lstrip('/')
            upload_file(ftp, local_path, remote_path)

def main():
    base = os.getcwd()
    print(f'Conectando a {FTP_HOST}...')
    try:
        ftp = ftplib.FTP(FTP_HOST)
        ftp.login(FTP_USER, FTP_PASS)
        ftp.set_pasv(True)
        print('Login OK. Directorio remoto:', ftp.pwd())

        # 1. Archivos base en root (excepto excluidos y .htaccess)
        print('\nSubiendo archivos base...')
        for item in os.listdir(base):
            if os.path.isfile(item) and item not in EXCLUDE_NAMES and item != '.htaccess' and not item.endswith('.ps1') and not item.endswith('.py'):
                upload_file(ftp, item, item)

        # 2. Carpetas principales
        for folder in ['app', 'config', 'public']:
            print(f'\nSubiendo carpeta {folder}/ ...')
            upload_tree(ftp, os.path.join(base, folder), folder)

        # 3. .htaccess (especial)
        if os.path.exists('.htaccess'):
            print('\nSubiendo .htaccess...')
            upload_file(ftp, '.htaccess', '.htaccess')

        ftp.quit()
        print('\nDeploy completo exitosamente.')
    except Exception as e:
        print(f'Error: {e}')
        sys.exit(1)

if __name__ == '__main__':
    main()
