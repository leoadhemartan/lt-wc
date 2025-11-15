# Conditional Fees - Feature Documentation

## Overview

The Conditional Fees system allows WooCommerce store owners to automatically apply surcharges or discounts based on the payment method selected by customers during checkout.

## Key Features

✅ **Multiple Fees** - Create unlimited fee configurations  
✅ **Payment Method Targeting** - Restrict fees to specific payment gateways  
✅ **Fee Types** - Fixed amounts or percentage-based  
✅ **Tax Support** - Make fees taxable or non-taxable  
✅ **Enable/Disable** - Toggle fees without deleting them  
✅ **Drag & Drop Ordering** - Organize fees visually  
✅ **AJAX Compatible** - Works with checkout updates  
✅ **Smart Detection** - Auto-applies when only one payment method exists

## Admin Interface

**Location:** WooCommerce > Settings > LT WC

### Fee Configuration Fields

| Field | Description |
|-------|-------------|
| **Enabled** | Checkbox to enable/disable the fee |
| **Fee Name** | Customer-facing name (e.g., "Credit Card Fee") |
| **Type** | Fixed or Percentage |
| **Amount** | Numeric value (e.g., 5.00 or 3.5) |
| **Payment Methods** | Multi-select dropdown of enabled payment gateways |
| **Taxable** | Whether to apply tax to the fee |

### Actions

- **+ Add Fee** - Creates a new fee row
- **Remove** - Deletes a fee (with confirmation)
- **Drag Handle** - Reorder fees by dragging

## Use Cases

### Credit Card Processing Fee
- **Name:** "Credit Card Processing Fee"
- **Type:** Percentage
- **Amount:** 3.5
- **Payment Methods:** Stripe, PayPal, Authorize.net
- **Taxable:** No

### Bank Transfer Discount
- **Name:** "Bank Transfer Discount"
- **Type:** Fixed
- **Amount:** -5.00 (negative for discount)
- **Payment Methods:** BACS, Direct Bank Transfer
- **Taxable:** No

### Express Checkout Fee
- **Name:** "Express Processing"
- **Type:** Fixed
- **Amount:** 10.00
- **Payment Methods:** Apple Pay, Google Pay
- **Taxable:** Yes

## Technical Implementation

### How It Works

1. Customer lands on checkout page
2. Selects a payment method
3. Plugin detects payment method via AJAX or session
4. Checks for matching conditional fees
5. Applies fees using `WC()->cart->add_fee()`
6. Cart totals recalculate
7. Fees display in order summary

### AJAX Handling

The system properly handles WooCommerce's `update_order_review` AJAX by:
- Parsing the `post_data` parameter from AJAX requests
- Extracting the `payment_method` field
- Applying fees before cart total calculations
- Respecting the `DOING_AJAX` constant

### Code Flow

```
Customer selects payment → AJAX triggers → parse_str($_POST['post_data']) 
→ Extract payment_method → Loop through fees → Match payment methods 
→ Calculate fee amount → WC()->cart->add_fee() → Display in cart
```

### Performance Considerations

- Fees are stored as a single option (`lt_wc_conditional_fees`)
- No database queries during checkout (uses cached option)
- Minimal overhead - only processes enabled fees
- Compatible with WooCommerce cart caching

## Database Schema

Fees are stored as a serialized array in `wp_options`:

```php
[
    [
        'enabled' => 'yes',
        'name' => 'Credit Card Fee',
        'type' => 'percentage',
        'amount' => '3.5',
        'payment_methods' => ['stripe', 'paypal'],
        'taxable' => 'no'
    ],
    // ... more fees
]
```

**Option Name:** `lt_wc_conditional_fees`  
**Autoload:** Yes

## Frontend Display

### Checkout Page
```
Subtotal:           $100.00
Shipping:            $10.00
Credit Card Fee:      $3.85  ← Applied fee
Tax:                  $8.27
---------------------------------
Total:              $122.12
```

### Order Emails & Thank You Page
Fees appear as separate line items with the configured name.

## Hooks for Developers

### Filter: Modify fees before applying
```php
add_filter( 'lt_wc_conditional_fees_apply', function( $fees ) {
    // Modify or remove fees programmatically
    return $fees;
} );
```

### Filter: Change fee calculation
```php
add_filter( 'lt_wc_conditional_fee_amount', function( $amount, $fee, $cart_total ) {
    // Custom calculation logic
    return $amount;
}, 10, 3 );
```

### Action: After fee is added
```php
add_action( 'lt_wc_conditional_fee_added', function( $fee_name, $fee_amount ) {
    // Log or track fee applications
}, 10, 2 );
```

## Testing Checklist

✅ Add multiple fees with different configurations  
✅ Test fixed and percentage fee types  
✅ Verify payment method filtering works  
✅ Check AJAX updates on checkout page  
✅ Confirm fees appear in cart, order, and emails  
✅ Test with only one payment gateway enabled  
✅ Verify taxable fees calculate correctly  
✅ Test drag & drop reordering  
✅ Check enable/disable toggles  
✅ Verify remove button with confirmation  

## Troubleshooting

### Fees not appearing on checkout
1. Check if fee is enabled
2. Verify payment method is selected in fee configuration
3. Ensure amount is greater than 0
4. Check for JavaScript errors in console
5. Confirm WooCommerce version compatibility

### Fees disappearing on AJAX update
- This is handled automatically by parsing `post_data`
- Ensure no theme/plugin conflicts with `woocommerce_cart_calculate_fees`

### Fees not taxable when they should be
- Verify "Taxable" checkbox is enabled
- Check WooCommerce tax settings are configured
- Ensure tax class is properly set in tax settings

## Security Considerations

✅ **Nonce Verification** - WooCommerce handles nonces in settings save  
✅ **Capability Checks** - Only admins can manage fees  
✅ **Input Sanitization** - All inputs sanitized with `sanitize_text_field()`  
✅ **Output Escaping** - All outputs escaped with `esc_html()`, `esc_attr()`  
✅ **ABSPATH Guard** - File cannot be accessed directly  

## Browser Compatibility

- Chrome ✅
- Firefox ✅
- Safari ✅
- Edge ✅
- Internet Explorer 11 ⚠️ (Limited support, WooCommerce requirement)

## Limitations

- Fees apply per payment method, not per product/category
- Cannot schedule fees (always active when enabled)
- No customer role restrictions (applies to all customers)
- Percentage fees based on cart contents + shipping (not taxes)

## Future Enhancements (Roadmap)

- [ ] Date range restrictions (e.g., holiday fees)
- [ ] Customer role-based fees
- [ ] Minimum/maximum order total conditions
- [ ] Product category restrictions
- [ ] Quantity-based thresholds
- [ ] Country/region-specific fees
- [ ] Fee preview on payment method selection
- [ ] Import/export fee configurations

## Support

For technical support or feature requests related to Conditional Fees, contact ltan.dev or create an issue on the plugin repository.
