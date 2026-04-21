import os
import ftplib
import sys

# FTP Credentials
FTP_HOST = 'domplacampo.com'
FTP_USER = 'ftp_insumos@domplacampo.com'
FTP_PASS = 'j0z^,R;}Z8ej'
FTP_DIR = '.' # Usuario FTP ya apunta a la carpeta correcta

# Files and directories to exclude
EXCLUDE = {'.git', 'Documentacion', '.env.example', 'deploy.py', 'implementation_plan.md'}

def upload_directory(ftp, local_path, remote_path):
    print(f"Uploading directory: {local_path} to {remote_path}")
    
    # Try to create the directory
    try:
        ftp.mkd(remote_path)
    except:
        pass # Directory might already exist

    for item in os.listdir(local_path):
        if item in EXCLUDE:
            continue
            
        local_item = os.path.join(local_path, item)
        remote_item = remote_path + '/' + item
        
        if os.path.isfile(local_item):
            print(f"  Uploading file: {item}")
            with open(local_item, 'rb') as f:
                ftp.storbinary(f'STOR {remote_item}', f)
        elif os.path.isdir(local_item):
            upload_directory(ftp, local_item, remote_item)

def main():
    local_root = '.'
    
    try:
        print(f"Connecting to {FTP_HOST}...")
        ftp = ftplib.FTP(FTP_HOST)
        ftp.login(FTP_USER, FTP_PASS)
        print("Login successful.")
        
        # In some setups, we might need to change directory to the target starting point
        # But here we'll use absolute paths or relative from login
        # Let's see where we are
        print("Remote current directory:", ftp.pwd())
        
        # Create target dir if it doesn't exist
        # The provided dir was /home/hch0akjjbhb7/public_html/insumos
        # But usually FTP user ftp_insumos@domplacampo.com is CHROOTED to public_html/insumos or similar.
        # Let's try to just upload to current dir if chrooted, or navigate.
        
        target_dir = '.' # Try uploading to the root of the FTP login first
        
        for item in os.listdir(local_root):
            if item in EXCLUDE or item == '.htaccess': # Handle .htaccess separately
                continue
            
            local_item = os.path.join(local_root, item)
            
            if os.path.isfile(local_item):
                print(f"Uploading file: {item}")
                with open(local_item, 'rb') as f:
                    ftp.storbinary(f'STOR {item}', f)
            elif os.path.isdir(local_item):
                upload_directory(ftp, local_item, item)
        
        # Upload root .htaccess
        print("Uploading .htaccess...")
        if os.path.exists('.htaccess'):
            with open('.htaccess', 'rb') as f:
                ftp.storbinary('STOR .htaccess', f)
                
        ftp.quit()
        print("Deployment completed successfully!")
        
    except Exception as e:
        print(f"Error during deployment: {e}")
        sys.exit(1)

if __name__ == '__main__':
    main()
