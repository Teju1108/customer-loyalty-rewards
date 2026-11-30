# Manual testing plan and results

Run each test on XAMPP and fill in the result/evidence. Do not mark tests passed until performed.

| Test | Steps | Expected result | Actual result / evidence | Status |
|---|---|---|---|---|
| Registration | Create customer with valid details | Account created; password hashed | Fill after test | Not run |
| Login | Login with correct credentials | Customer session starts | Fill after test | Not run |
| Invalid code | Submit unknown code | Rejected; no points credited | Fill after test | Not run |
| Valid code | Submit unused code | Code redeemed; points credited once | Fill after test | Not run |
| Reused code | Submit same code again | Rejected; no additional points | Fill after test | Not run |
| Insufficient points | Try reward costing more than balance | Redemption rejected | Fill after test | Not run |
| Reward redemption | Redeem with enough points and stock | Confirmation and balance/stock update | Fill after test | Not run |
| Admin code generation | Generate batch of codes | Codes created uniquely | Fill after test | Not run |
| Customer blocking | Block customer; attempt login | Blocked user cannot access account | Fill after test | Not run |
| Fraud prevention | Repeat/invalid code attempts | Rejections logged where configured | Fill after test | Not run |

Also review admin authorization, CSRF validation, output escaping and error handling.
