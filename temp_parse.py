import os

try:
    import PyPDF2
except ImportError:
    import subprocess
    import sys
    subprocess.check_call([sys.executable, "-m", "pip", "install", "pypdf2"])
    import PyPDF2

directory = "c:/xampp/htdocs/scholarship/file-sy"
for filename in os.listdir(directory):
    if filename.endswith(".pdf"):
        filepath = os.path.join(directory, filename)
        print(f"\n--- {filename} ---")
        try:
            reader = PyPDF2.PdfReader(filepath)
            first_page = reader.pages[0].extract_text()
            print(first_page[:800]) # Print first 800 characters to get the gist of the form fields
        except Exception as e:
            print(f"Error reading {filename}: {e}")
