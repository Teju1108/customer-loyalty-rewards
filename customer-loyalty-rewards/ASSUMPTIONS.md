# Assumptions
- Purchase proof is a unique code printed inside each box; no receipt upload is required.
- Admin creates products and generates codes in batches; codes are handed to packaging/printing process.
- Code redemption awards the points stored on that code, not a customer-entered value.
- Each code is unique and one-time; redemption is transactionally locked to avoid race-condition double claims.
- Rewards require an active reward, available inventory and sufficient balance; redemption deducts points and stock atomically.
- Admin can review users, code history, reward redemptions and fraud logs. Blocking disables customer login.
- Fraud logs include invalid/reused code attempts and IP address; logs are a basic signal, not a full fraud analytics service.
- Customer deletion cascades point history but redeemed codes retain nullable customer linkage; operational deletion should be reviewed.
- Codes use random hexadecimal tokens. A production rollout should distribute them securely and protect admin credentials.
