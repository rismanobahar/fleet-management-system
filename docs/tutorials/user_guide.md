## Purpose: A guide for Staff (non-developers)

# 📘 Employee Vehicle Check — User Guide

## How to initiate an inspection
1. Log in to the Fleet Management System.
2. Click **New Inspection**.
3. Select the Product Line and the vehicle to inspect.
4. Complete each checklist item (mark **OK**, **Needs Repair**, or **N/A**; add notes and photos when applicable).
5. Click **Generate PDF** to submit and save the report.

## Where PDFs are saved
- Generated PDFs are available in the **Reports → Inspections** page for download.
- On the server they are stored under `storage/reports`.

## Troubleshooting
- If PDF generation fails: ensure the queue worker is running and `storage/reports` is writable.
- If your inspection doesn't appear: check network connectivity and confirm the form submission succeeded.