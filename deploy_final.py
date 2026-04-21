"""
deploy_final.py
Deploy to the CORRECT web root (FTP home directory)
NOT to public_html/insumos - that was the old location
"""
import ftplib
import os

FTP_HOST = 'domplacampo.com'
FTP_USER = 'ftp_insumos@domplacampo.com'
FTP_PASS = 'j0z^,R;}Z8ej'

# The FTP home IS the web root
REMOTE_BASE = ''  # Empty string = FTP home directory

# Archivos y directorios locales a excluir del deploy
EXCLUDE_NAMES = {
    '.git', '.claude', 'Documentacion', '.env.example',
    'implementation_plan.md', 'node_modules',
    # Scripts de deploy locales
    'deploy.py', 'deploy_fix500.py', 'deploy_correct.py', 'deploy_with_env.py', 'deploy_final.py',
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
    """Create remote directories if they don't exist"""
    if not remote_path or remote_path == '.':
        return
    parts = remote_path.split('/')
    path = ''
    for part in parts:
        if not part:
            continue
        path = path + '/' + part if path else part
        try:
            ftp.mkd(path)
        except ftplib.error_perm:
            pass  # Directory probably already exists

def upload_file(ftp, local_path, remote_path):
    """Upload a single file via FTP"""
    global uploaded
    remote_dir = os.path.dirname(remote_path)
    ensure_remote_dir(ftp, remote_dir)
    with open(local_path, 'rb') as f:
        ftp.storbinary(f'STOR {remote_path}', f)
    uploaded += 1
    print(f'  OK  {remote_path}')

def upload_directory(ftp, local_dir, remote_dir):
    """Recursively upload a directory"""
    ensure_remote_dir(ftp, remote_dir)
    for item in sorted(os.listdir(local_dir)):
        if item in EXCLUDE_NAMES:
            continue
        local_item = os.path.join(local_dir, item)

        # Build remote path
        if remote_dir:
            remote_item = remote_dir + '/' + item
        else:
            remote_item = item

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
    print('='*60)
    print('FINAL DEPLOYMENT TO FTP WEB ROOT')
    print('='*60)
    print()
    print(f'Conectando a {FTP_HOST}...')
    ftp = ftplib.FTP(FTP_HOST)
    ftp.login(FTP_USER, FTP_PASS)
    print(f'Done Login OK')
    print(f'FTP home (web root): {ftp.pwd()}')
    print()

    # 1. Upload .htaccess first (critical for routing)
    print('--- Step 1: Uploading .htaccess ---')
    if os.path.exists('.htaccess'):
        upload_file(ftp, '.htaccess', '.htaccess')
    else:
        print('  MISSING: .htaccess not found')

    # 2. Upload .env (critical for database connection)
    print()
    print('--- Step 2: Uploading .env (CRITICAL) ---')
    if os.path.exists('.env'):
        upload_file(ftp, '.env', '.env')
        print('  WARNING: .env contains sensitive credentials')
    else:
        print('  MISSING: .env file not found - database will not connect!')

    # 3. Upload root index.php
    print()
    print('--- Step 3: Uploading root index.php ---')
    if os.path.exists('index.php'):
        upload_file(ftp, 'index.php', 'index.php')
    else:
        print('  MISSING: index.php not found')

    # 4. Upload directories
    print()
    print('--- Step 4: Uploading directories ---')
    for item in sorted(os.listdir('.')):
        if item in EXCLUDE_NAMES or item.startswith('.'):
            continue
        local_item = item

        if os.path.isdir(local_item):
            if item in EXCLUDE_DIRS:
                print(f'  [SKIP] {item}/')
                continue
            print(f'[DIR] {item}/')
            upload_directory(ftp, local_item, item)
        elif os.path.isfile(local_item):
            if item not in ['index.php', '.htaccess', '.env']:
                try:
                    upload_file(ftp, local_item, item)
                except Exception as e:
                    print(f'  ERR  {item}: {e}')

    ftp.quit()
    print()
    print('='*60)
    print(f'SUCCESS: {uploaded} archivos subidos al FTP root')
    if errors:
        print(f'ERROR ({len(errors)}): {errors}')
    else:
        print('SUCCESS: Sin errores')
    print('='*60)
    print()
    print('NEXT STEPS:')
    print('  1. Visit: https://insumos.domplacampo.com/diag.php')
    print('  2. Check the diagnostic report for any errors')
    print('  3. If database connects OK, try: https://insumos.domplacampo.com/')
    print('  4. Clear browser cache (Ctrl+Shift+Delete) if needed')

if __name__ == '__main__':
    main()
