# reCAPTCHA Integration Documentation

This document describes the CAPTCHA implementation in the ThumbLab application using Google reCAPTCHA.

## Overview

The CAPTCHA system provides protection against bots and automated attacks on sensitive endpoints like:
- User registration
- User login 
- Support ticket creation
- Payment processing

## Configuration

### Environment Variables

Add these variables to your `.env` file:

```bash
# Google reCAPTCHA Configuration
NOCAPTCHA_SITEKEY=your_site_key_here
NOCAPTCHA_SECRET=your_secret_key_here
```

### Getting reCAPTCHA Keys

1. Visit [Google reCAPTCHA Admin Console](https://www.google.com/recaptcha/admin)
2. Create a new site
3. Choose reCAPTCHA type:
   - **v2**: "I'm not a robot" checkbox
   - **v2 Invisible**: Invisible background verification
   - **v3**: Score-based risk analysis
4. Add your domain(s)
5. Copy the Site Key and Secret Key to your `.env` file

## Backend Implementation

### Middleware

The `VerifyRecaptcha` middleware validates CAPTCHA responses:

```php
// Apply to routes
Route::post('/login', [AuthController::class, 'login'])->middleware('recaptcha');
Route::post('/register', [AuthController::class, 'register'])->middleware('recaptcha');
```

### Service Class

The `CaptchaService` provides CAPTCHA functionality:

```php
use App\Services\CaptchaService;

$captchaService = new CaptchaService();

// Verify CAPTCHA response
$result = $captchaService->verify($token, $clientIp);

// Get frontend configuration
$config = $captchaService->getFrontendConfig();
```

### API Endpoints

- `GET /api/captcha/config` - Get CAPTCHA configuration
- `GET /api/captcha/script-url` - Get reCAPTCHA script URL
- `POST /api/captcha/verify` - Verify CAPTCHA response

## Frontend Implementation

### Vue Components

#### RecaptchaComponent

Basic reCAPTCHA component supporting all versions:

```vue
<template>
  <RecaptchaComponent
    version="v2"
    theme="light"
    size="normal"
    @verified="onVerified"
    @expired="onExpired"
    @error="onError"
  />
</template>

<script>
import RecaptchaComponent from '@/components/RecaptchaComponent.vue'

export default {
  components: { RecaptchaComponent },
  methods: {
    onVerified(token) {
      console.log('CAPTCHA verified:', token)
    },
    onExpired() {
      console.log('CAPTCHA expired')
    },
    onError() {
      console.log('CAPTCHA error')
    }
  }
}
</script>
```

#### SecureForm

Enhanced form component with built-in CAPTCHA support:

```vue
<template>
  <SecureForm
    action="/api/auth/login"
    method="POST"
    :requires-captcha="true"
    captcha-version="v2"
    @success="onSuccess"
    @error="onError"
  >
    <template #default="{ loading, errors }">
      <!-- Your form fields here -->
    </template>
    
    <template #actions="{ loading, canSubmit }">
      <button type="submit" :disabled="!canSubmit">
        Submit
      </button>
    </template>
  </SecureForm>
</template>
```

## reCAPTCHA Versions

### Version 2 (Checkbox)

- Shows "I'm not a robot" checkbox
- User interaction required
- Good balance of security and UX

```vue
<RecaptchaComponent version="v2" />
```

### Version 2 Invisible

- No visible widget
- Activates on form submission
- Seamless user experience

```vue
<RecaptchaComponent version="invisible" />
```

### Version 3

- Score-based verification (0.0 to 1.0)
- No user interaction
- Requires action parameter

```vue
<RecaptchaComponent 
  version="v3" 
  action="login"
/>
```

## Customization Options

### Theme and Size

```vue
<RecaptchaComponent
  theme="dark"          <!-- light, dark -->
  size="compact"        <!-- normal, compact -->
  badge="bottomleft"    <!-- bottomright, bottomleft, inline -->
/>
```

### Callbacks

```vue
<RecaptchaComponent
  @verified="handleVerified"
  @expired="handleExpired"
  @error="handleError"
/>
```

## Security Features

### Anti-Replay Protection

- CAPTCHA responses are cached to prevent reuse
- 5-minute cache timeout

### IP Validation

- Client IP is sent to Google for verification
- Helps detect suspicious activity

### Score Thresholds (v3)

Configure minimum scores in `config/services.php`:

```php
'recaptcha' => [
    'minimum_score' => 0.5,
    'score_threshold' => 0.7,
]
```

## Error Handling

### Common Errors

- `missing-input-secret`: Secret key is missing
- `invalid-input-secret`: Secret key is invalid
- `missing-input-response`: CAPTCHA response is missing
- `invalid-input-response`: CAPTCHA response is invalid
- `timeout-or-duplicate`: Response has timed out or been used

### Client-Side Handling

```javascript
// Handle verification failure
onError(error) {
  if (error.includes('timeout')) {
    this.showMessage('CAPTCHA expired. Please try again.')
  } else {
    this.showMessage('CAPTCHA verification failed.')
  }
}
```

## Testing

### Development Environment

CAPTCHA is automatically bypassed in testing environment.

### Test Keys

For development, use Google's test keys:

```bash
# Test keys (always pass)
NOCAPTCHA_SITEKEY=6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI
NOCAPTCHA_SECRET=6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe
```

## Troubleshooting

### CAPTCHA Not Loading

1. Check console for JavaScript errors
2. Verify site key is correct
3. Ensure domain is registered with Google
4. Check network connectivity

### Verification Failing

1. Verify secret key is correct
2. Check server logs for error codes
3. Ensure HTTPS in production
4. Verify webhook signature if applicable

### Mobile Issues

The component automatically scales on mobile devices:

```css
@media (max-width: 640px) {
  .g-recaptcha {
    transform: scale(0.85);
    transform-origin: 0 0;
  }
}
```

## Best Practices

1. **Use v2 for most forms** - Good balance of security and UX
2. **Use v3 for high-traffic forms** - Better user experience
3. **Always validate server-side** - Never trust client-side validation alone
4. **Implement proper error handling** - Show helpful error messages
5. **Test on mobile devices** - Ensure proper scaling and functionality
6. **Monitor score distributions** - Adjust thresholds based on traffic patterns

## Production Checklist

- [ ] Replace test keys with production keys
- [ ] Add production domain to reCAPTCHA configuration
- [ ] Enable HTTPS (required for production)
- [ ] Configure proper error logging
- [ ] Test all CAPTCHA-protected endpoints
- [ ] Set appropriate score thresholds for v3
- [ ] Monitor CAPTCHA verification rates

## Support

For issues with this implementation:
1. Check the Laravel logs for error details
2. Verify reCAPTCHA configuration in Google Console
3. Test with Google's test keys first
4. Review network requests in browser dev tools