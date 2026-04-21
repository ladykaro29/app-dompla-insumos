"""
deploy_with_env.py
Deploy everything including .env file to fix database connection issues
"""
import ftplib
import os

FTP_HOST = 'domplacampo.com'
FTP_USER = 'ftp_insumos@domplacampo.com'
FTP_PASS = 'j0z^,R;}Z8ej'

REMOTE_BASE = 'public_html/insumos'

# Archivos y directorios locales a excluir del deploy
EXCLUDE_NAMES = {
    '.git', '.claude', 'Documentacion', '.env.example',
    'implementation_plan.md', 'node_modules',
    # Scripts de deploy locales
    'deploy.py', 'deploy_fix500.py', 'deploy_correct.py', 'deploy_with_env.py',
    'deploy_all.py', 'deploy_modules.py',
    # Archivos de prueba/debug locales
    'check_remote.py', 'get_pwd.ps1', 'list_all.ps1',
    'list_public.ps1', 'list_public_html.ps1', 'list_remote.ps1',
    'read_root_htaccess.ps1', 'restore_htaccess.ps1', 'simple_list.ps1',
    'test_root.ps1', 'clean_htaccess.ps1',
    'test.txt', 'test_htaccess.htaccess', 'empty.htaccess',
    'root_test.php', 'index.html',
}

# Directorios a excluir completamente
EXCLUDE_DIRS = {'public_html', '.git', '.claude', 'node_modules'}

uploaded = 0
errors = []

def ensure_remote_dir(ftp, remote_path):
    parts = remote_path.split('/')
    path = ''
    for part in parts:
        if not part:
            continue
        path = path + '/' + part if path else part
        try:
            ftp.mkd(path)
        except ftplib.error_perm:
            pass

def upload_file(ftp, local_path, remote_path):
    global uploaded
    ensure_remote_dir(ftp, os.path.dirname(remote_path))
    with open(local_path, 'rb') as f:
        ftp.storbinary(f'STOR {remote_path}', f)
    uploaded += 1
    print(f'  OK  {remote_path}')

def upload_directory(ftp, local_dir, remote_dir):
    ensure_remote_dir(ftp, remote_dir)
    for item in sorted(os.listdir(local_dir)):
        if item in EXCLUDE_NAMES:
            continue
        local_item = os.path.join(local_dir, item)
        remote_item = remote_dir + '/' + item

        if os.path.isdir(local_item):
            if item in EXCLUDE_DIRS:
                continue
            upload_directory(ftp, local_item, remote_item)
        elif os.path.isfile(local_item):
            try:
                upload_file(ftp, local_item, remote_item)
            except Exception as e:
                print(f'  ERR  {remote_item}: {e}')
                errors.append(remote_item)

def main():
    print(f'Conectando a {FTP_HOST}...')
    ftp = ftplib.FTP(FTP_HOST)
    ftp.login(FTP_USER, FTP_PASS)
    print(f'Login OK. FTP root: {ftp.pwd()}')
    print(f'Destino: {REMOTE_BASE}')
    print()

    # Subir .htaccess primero (archivo critico de routing)
    print('--- Uploading .htaccess ---')
    if os.path.exists('.htaccess'):
        upload_file(ftp, '.htaccess', REMOTE_BASE + '/.htaccess')

    # Subir .env (CRÍTICO para la conexión a BD)
    print()
    print('--- Uploading .env (CRITICAL) ---')
    if os.path.exists('.env'):
        upload_file(ftp, '.env', REMOTE_BASE + '/.env')
        print('  ⚠️  IMPORTANTE: .env contiene credenciales sensibles')
    else:
        print('  ERR  .env file not found locally')

    print()
    print('--- Uploading root files ---')
    if os.path.exists('index.php'):
        upload_file(ftp, 'index.php', REMOTE_BASE + '/index.php')

    print()
    print('--- Uploading directories ---')

    # Subir directorios principales
    for item in sorted(os.listdir('.')):
        if item in EXCLUDE_NAMES or item.startswith('.'):
            continue
        local_item = item
        remote_item = REMOTE_BASE + '/' + item

        if os.path.isdir(local_item):
            if item in EXCLUDE_DIRS:
                print(f'  SKIP dir  {item}')
                continue
            print(f'--- {item}/ ---')
            upload_directory(ftp, local_item, remote_item)
        elif os.path.isfile(local_item):
            if item not in ['index.php']:
                try:
                    upload_file(ftp, local_item, remote_item)
                except Exception as e:
                    print(f'  ERR  {item}: {e}')

    ftp.quit()
    print()
    print(f'Completado: {uploaded} archivos subidos a {REMOTE_BASE}')
    if errors:
        print(f'Errores ({len(errors)}): {errors}')
    else:
        print('Sin errores.')
    print()
    print('=== NEXT STEPS ===')
    print('1. Visit: https://insumos.domplacampo.com/diag.php')
    print('2. Check the diagnostic report')
    print('3. If database connection is OK, the 500 error should be resolved')
    print('4. Clear your browser cache or open in private/incognito mode')

if __name__ == '__main__':
    main()
