# Seema Nidhi — Database / ER Diagram (Text)

```
┌───────────────┐        ┌─────────────────┐         ┌────────────────────┐
│  users        │ 1───1  │  user_profiles  │         │   otps             │
├───────────────┤        ├─────────────────┤         ├────────────────────┤
│ id            │        │ user_id   FK    │         │ mobile_number      │
│ customer_id   │        │ first_name      │         │ otp_code           │
│ mobile_number │        │ aadhaar_number  │         │ purpose            │
│ email         │        │ pan_number      │         │ expires_at         │
│ password      │        │ address, city,  │         │ verified           │
│ mpin_hash     │        │ pincode, state  │         └────────────────────┘
│ role          │        │ occupation_type │
│ status        │        │ monthly_income  │
│ credit_score  │        │ bank_*          │
└──────┬────────┘        └─────────────────┘
       │ 1
       │
       │ N
┌──────┴────────────────┐ 1   N ┌────────────────────┐
│  loan_applications    │──────►│ loan_documents     │
├───────────────────────┤       └────────────────────┘
│ id                    │
│ application_no        │ 1   N ┌────────────────────┐
│ user_id          FK   │──────►│ loan_references    │
│ loan_type             │       └────────────────────┘
│ requested_amount      │ 1   1 ┌────────────────────┐
│ tenure_months         │──────►│ loan_offers        │
│ status                │       ├────────────────────┤
│ workflow_history JSON │       │ approved_amount    │
│ risk_score            │       │ interest_rate      │
└──────┬────────────────┘       │ emi_amount         │
       │                        │ total_payable      │
       │ 1   N                  └────────────────────┘
       ▼
┌────────────────────┐  1   N  ┌────────────────────┐
│ emi_schedules      │────────►│ emi_payments       │
├────────────────────┤         └────────────────────┘
│ loan_application_id│
│ installment_no     │
│ due_date           │
│ principal_amount   │
│ interest_amount    │
│ total_due          │
│ status             │
└────────────────────┘

users 1───N fd_accounts
users 1───N rd_accounts ─── 1───N rd_installments
users 1───N savings_accounts
users 1───N transactions
users 1───N notifications
users 1───N audit_logs
users 1───N login_history
```

## Key relationships

- A `user` (customer) has one `user_profile`, many `loan_applications`, many `fd_accounts`, `rd_accounts`, `savings_accounts`, `transactions`.
- A `loan_application` has many `loan_documents`, `loan_references`, has one current `loan_offer`, one `loan_agreement`, many `emi_schedules`.
- Each `emi_schedule` has many `emi_payments`.
- Every state change is recorded in `loan_applications.workflow_history` (JSON column).
- Every admin action is recorded in `audit_logs`.
