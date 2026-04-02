# Smoke checklist

## Setup
- [ ] WordPress installed
- [ ] WooCommerce active
- [ ] Plugin active
- [ ] GNU Taler merchant backend reachable over HTTPS

## Admin
- [ ] Gateway visible under WooCommerce > Settings > Payments
- [ ] Invalid config shows warning
- [ ] Valid config saves correctly
- [ ] Health endpoint returns success

## Checkout
- [ ] GNU Taler appears in checkout when currency matches
- [ ] Order enters on-hold after checkout
- [ ] Taler metadata saved on order
- [ ] Thank-you page shows pay URI
- [ ] QR image renders
- [ ] Polling updates status

## Payment sync
- [ ] Unpaid state remains on-hold
- [ ] Paid state completes order
- [ ] Order note added on payment

## Refunds
- [ ] Admin refund request triggers refund service
- [ ] Refund note stored on order
- [ ] Refund errors surfaced clearly
