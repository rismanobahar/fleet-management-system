# Approval Workflow — Quick Start 🔄

A short, role-focused quick start to submit, review, and finalize trip requests based on the approval flowchart in `docs/concepts/approval_overview.md`.

---

## Quick Start (1‑page) ✅
- Driver: Submit request → status becomes **Pending Manager** → wait for manager notification.
- Manager: Review → Approve (moves to **Pending Admin**) or Reject (sends notification to Driver).
- Fleet Admin: Check inventory → Assign vehicle and mark **Approved** (generates gate pass PDF) or set to **Waitlist/Rejected**.

---

## Driver — How to submit 💡
1. Log in and open **Dashboard** → **Request Trip**.
2. Fill required fields (date/time, origin, destination, passengers, notes).
3. Click **Submit**.
4. Expected result: new request appears in your dashboard with badge `Pending Manager`; you get an in‑app notification and optional email.

---

## Manager — How to review 🔍
1. Open **Approvals** or **Manager Queue**.
2. Click a request to view details and attached files.
3. Choose **Approve** or **Reject**; add an optional comment.
4. Approve → request status becomes `Pending Admin`; Reject → Driver receives notification and status `Rejected`.

---

## Fleet Admin — Finalize & Assign 🚚
1. Open **Admin Approvals** (requests with `Pending Admin`).
2. Check vehicle availability and inventory.
3. If available: click **Assign Vehicle** → set vehicle ID and mark **Approved**. This updates vehicle status to `IN USE`.
4. If not available: mark **Waitlist** or **Rejected** and notify the driver.
5. On approval: system generates gate pass PDF (download/print button available).

---

## Status mapping & notifications 🔔
- `Pending Manager` → awaiting manager action (Driver notified on change).
- `Pending Admin` → awaiting fleet admin inventory check.
- `Approved` → vehicle reserved, gate pass generated.
- `Rejected` → driver notified, request closed.
- `Waitlist` → queued until a vehicle becomes available.

---

## Troubleshooting & common issues ⚠️
- No notification received: check user email settings and notification preferences.
- Request stuck at `Pending Manager`: confirm manager role/assignment and check logs for routing errors.
- Gate pass not generated: verify PDF generator service or queue worker status.

---

## Next steps ✨
If this looks good, I can expand this into a full user guide with:
- Screenshots or annotated UI mockups
- Role-specific checklists and keyboard shortcuts
- Troubleshooting procedures for common server-side issues (logs, queues)

Please review this quick start and tell me what to add or change — I’ll then expand into a full guide.