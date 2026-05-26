# HANDOVER.md

## Platform Audit Engine Overview

This script was built to check transaction records and apply basic compliance validation before totals are calculated.

The system reads each transaction from the array and checks:
- GST status
- transaction category
- description values
- billing issues

After validation, the results are shown inside a HTML table with warnings and totals.

---

# How Invalid Transactions Are Detected

The script checks if a transaction under the "R&D Dev" category contains words related to marketing or advertising.

For example:
- Marketing
- Adwords

If these words are found in the description, the transaction is automatically flagged as:

[COMPLIANCE INCONSISTENCY: Non-Eligible R&D Activity]

The value is then excluded from eligible R&D totals and treated as operational activity instead.

This helps avoid non-compliant R&D reporting.

---

# GST Calculation Method

If GST status is marked as Included, the script automatically converts the value back to the before-GST amount using:

Amount / 1.1

If GST is Exempt, the value stays unchanged.

---

# Billing Exception Handling

If an Insurance transaction contains a value of exactly $0, the system throws a critical warning:

[CRITICAL EXCEPTION: Active Policy Billing Omission]

This was added to help identify failed invoice or policy generation issues.

---

# How To Run The Script

1. Start Apache using XAMPP
2. Place the file inside the htdocs folder
3. Open browser and run:

http://localhost/my-practical-support-test/audit_engine.php

4. Verify:
- GST calculations
- compliance warnings
- billing exception warnings
- final totals

---

# Expected Results

TX-101:
Should remain valid under R&D totals.

TX-102:
Should correctly calculate GST-exclusive amount.

TX-103:
Should be flagged because it contains marketing/adwords related wording.

TX-104:
Should trigger billing omission exception because amount is $0.

---

# Notes

The script was kept straightforward so the validation flow can be followed easily during testing and future modifications.

The main focus was to make the calculations and exception handling clear enough for quick operational review without needing a full database connection or additional setup.