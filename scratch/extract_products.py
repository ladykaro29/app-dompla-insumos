import openpyxl
import json

def extract_from_sheet(sheet):
    rows = list(sheet.iter_rows(values_only=True))
    header_row_index = -1
    for i, row in enumerate(rows):
        if any(row):
            header_row_index = i
            break
    
    if header_row_index == -1: return []
    
    headers = [str(cell).strip() if cell else None for cell in rows[header_row_index]]
    data = []
    for row in rows[header_row_index + 1:]:
        if any(row):
            item = dict(zip(headers, row))
            # Clean up the dict
            clean_item = {k: v for k, v in item.items() if k is not None}
            if clean_item:
                data.append(clean_item)
    return data

def excel_to_json(file_path):
    wb = openpyxl.load_workbook(file_path)
    all_data = {}
    for sheet_name in wb.sheetnames:
        all_data[sheet_name] = extract_from_sheet(wb[sheet_name])
    return all_data

if __name__ == "__main__":
    wb = openpyxl.load_workbook('Documentacion/PRODUCTOS AGRICOLAS NAHUM (1).xlsx')
    sheet = wb['PRODUCTOS']
    for row in sheet.iter_rows(values_only=True):
        print(row)
