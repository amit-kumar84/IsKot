# Seema Nidhi — REST API Documentation

Base URL: `http://localhost:8000/api/v1`

All authenticated endpoints require:
```
Authorization: Bearer {token}
Accept: application/json
```

## Authentication

### POST /auth/send-otp
```json
{ "mobile_number": "9999999999" }
```
**Response:**
```json
{ "ok": true, "otp_id": 1, "message": "OTP sent", "dev_code": "123456" }
```

### POST /auth/verify-otp
```json
{ "mobile_number": "9999999999", "otp": "123456" }
```
**Response:**
```json
{
  "ok": true,
  "user": { "id": 4, "mobile_number": "9999999999", "role": "customer" },
  "token": "1|XYZ...",
  "needs_mpin": true
}
```

### POST /auth/set-mpin
```json
{ "mpin": "1234" }
```

### POST /auth/login-mpin
```json
{ "mobile_number": "9999999999", "mpin": "1234" }
```

### POST /auth/logout
*(no body)*

### GET /me
Returns current user with profile.

---

## Loans

### GET /loans
List my loan applications (paginated).

### POST /loans
```json
{
  "loan_type": "personal",
  "requested_amount": 200000,
  "tenure_months": 24,
  "purpose": "Home renovation"
}
```

### GET /loans/{id}
Get a single loan with offer, agreement, EMI schedule.

### POST /loans/{id}/accept-offer
Accept the pending offer. EMI schedule is auto-generated.

---

## EMI

### GET /emi
List EMI schedule for all my loans (paginated).

### POST /emi/{id}/pay
Pay an EMI.

```json
{ "mode": "online" }
```

---

## Deposits

### POST /fd
```json
{ "deposit_amount": 50000, "tenure_months": 24 }
```

### POST /rd
```json
{ "monthly_installment": 2000, "tenure_months": 24 }
```

### GET /transactions
List my transactions.

---

## Admin (role: admin/manager/officer)

### GET /admin/dashboard
Returns aggregate KPIs.

### GET /admin/loans?status=submitted
Filter loans by status.

### POST /admin/loans/{id}/approve
### POST /admin/loans/{id}/reject
```json
{ "reason": "Insufficient income proof" }
```

### POST /admin/loans/{id}/disburse
Disburses approved + signed loan, creates `credit` transaction.

---

## Error Format
```json
{ "ok": false, "message": "Invalid OTP" }
```
HTTP statuses: `200` OK, `201` Created, `401` Unauthorized, `403` Forbidden, `404` Not Found, `422` Validation, `500` Server.

## Rate Limits
- OTP: 5 requests per 5 minutes per mobile.
- API: 60 requests per minute per IP.
