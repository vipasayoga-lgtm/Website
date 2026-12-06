<?php

use App\Core\View;

$pageTitle = 'Sign up — Vipasa Yoga';
$pageCss = 'auth';
?>
<div class="auth-page">
    <div class="auth-split auth-split--compact">
        <div class="auth-split__branding">
            <div class="auth-split__bg-photo"></div>
            <div class="auth-split__logo-box">
                <img class="auth-split__logo-img" src="/assets/img/brand/loginlogo-gold.png" alt="Vipasa Yoga Logo">
            </div>
            <div class="auth-split__quote-wrap">
                <div class="auth-split__quote-main">
                    <span class="auth-split__quote-mark">“</span>
                    <p class="auth-split__quote">The pose begins the moment you want to leave it.</p>
                </div>
                <div class="auth-split__quote-divider"></div>
                <p class="auth-split__quote-sub">Begin your journey today. One breath at a time.</p>
            </div>
        </div>
        <div class="auth-split__form-side">
            <div class="auth-split__form-inner">
                <a href="/" class="auth-back-btn btn btn-ghost btn-sm">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M10.5 12l-4-4 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Back to home
                </a>
                <h1 class="auth-card__title">Create your account</h1>
                <p class="auth-card__subtitle">Start your yoga journey in under a minute.</p>
                <div class="auth-social">
                    <a href="/auth/google" id="google-signup-link" class="btn btn-secondary btn-block btn-lg flex items-center justify-center gap-2">
                        <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true">
                            <path fill="#4285F4" d="M17.64 9.2c0-.64-.06-1.25-.16-1.84H9v3.48h4.84a4.14 4.14 0 0 1-1.8 2.72v2.26h2.9c1.7-1.57 2.7-3.88 2.7-6.62Z"/>
                            <path fill="#34A853" d="M9 18c2.43 0 4.47-.8 5.96-2.18l-2.9-2.26c-.8.54-1.84.86-3.06.86-2.35 0-4.34-1.59-5.05-3.72H.98v2.33A9 9 0 0 0 9 18Z"/>
                            <path fill="#FBBC05" d="M3.95 10.7A5.4 5.4 0 0 1 3.68 9c0-.59.1-1.17.27-1.7V4.97H.98A9 9 0 0 0 0 9c0 1.45.35 2.83.98 4.03l2.97-2.33Z"/>
                            <path fill="#EA4335" d="M9 3.58c1.32 0 2.5.46 3.44 1.35l2.58-2.58C13.46.89 11.43 0 9 0A9 9 0 0 0 .98 4.97l2.97 2.33C4.66 5.17 6.65 3.58 9 3.58Z"/>
                        </svg>
                        Continue with Google
                    </a>
                </div>
                <div class="auth-divider">or sign up with email</div>
                <form id="signup-form" novalidate>
                    <div class="form-group">
                        <input type="text" id="name" name="name" class="form-group__control" placeholder=" " required autocomplete="name">
                        <label class="form-group__label" for="name">Full name</label>
                        <div class="form-group__hint"></div>
                        <div class="form-group__error"></div>
                    </div>
                    <div class="form-group">
                        <input type="email" id="email" name="email" class="form-group__control" placeholder=" " required autocomplete="username">
                        <label class="form-group__label" for="email">Email address</label>
                        <div class="form-group__hint"></div>
                        <div class="form-group__error"></div>
                    </div>
                    <div class="form-group">
                        <input type="tel" id="phone" name="phone" class="form-group__control" placeholder=" " autocomplete="tel">
                        <label class="form-group__label" for="phone">Phone number</label>
                        <div class="form-group__hint">Optional — used for booking reminders</div>
                        <div class="form-group__error"></div>
                    </div>
                    <div class="form-group">
                        <input type="password" id="password" name="password" class="form-group__control" placeholder=" " required autocomplete="new-password">
                        <label class="form-group__label" for="password">Password</label>
                        <div class="form-group__hint">At least 8 characters</div>
                        <div class="form-group__error"></div>
                    </div>
                    <div class="form-group">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-group__control" placeholder=" " required autocomplete="new-password">
                        <label class="form-group__label" for="password_confirmation">Confirm password</label>
                        <div class="form-group__hint"></div>
                        <div class="form-group__error"></div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg" id="signup-submit">Create account</button>
                </form>
                <p class="auth-card__footer">Already have an account? <a href="/login" id="login-link">Log in</a></p>
            </div>
        </div>
    </div>
</div>
<script type="module">
import { apiPost } from '/assets/js/modules/api.js';
import toast from '/assets/js/modules/toast.js';
import { showFieldError, clearFieldError } from '/assets/js/modules/validation.js';

const form = document.getElementById('signup-form');
const submitBtn = document.getElementById('signup-submit');

const inputs = {
    name: document.getElementById('name'),
    email: document.getElementById('email'),
    phone: document.getElementById('phone'),
    password: document.getElementById('password'),
    password_confirmation: document.getElementById('password_confirmation'),
};

const params = new URLSearchParams(window.location.search);
const googleError = params.get('google_error');
if (googleError === 'not_configured') {
    toast.error('Google sign-in isn\'t configured yet. Please use email/password.');
} else if (googleError === 'failed') {
    toast.error('Google sign-in failed. Please try again.');
}

const redirectTo = params.get('redirect');
if (redirectTo) {
    const googleBtn = document.getElementById('google-signup-link');
    if (googleBtn) googleBtn.href = '/auth/google?redirect=' + encodeURIComponent(redirectTo);
    const loginLink = document.getElementById('login-link');
    if (loginLink) loginLink.href = '/login?redirect=' + encodeURIComponent(redirectTo);
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    // Clear previous errors
    Object.values(inputs).forEach(clearFieldError);

    submitBtn.classList.add('is-loading');
    submitBtn.disabled = true;

    try {
        const result = await apiPost('/api/auth/signup', {
            name: inputs.name.value.trim(),
            email: inputs.email.value.trim(),
            phone: inputs.phone.value.trim(),
            password: inputs.password.value,
            password_confirmation: inputs.password_confirmation.value,
            redirect: redirectTo || '',
        });

        toast.success(result.message || 'Account created successfully!');
        window.location.href = result.data?.redirect || '/onboarding/get-started';
    } catch (err) {
        if (err.errors) {
            Object.entries(err.errors).forEach(([field, messages]) => {
                const input = inputs[field];
                if (input) showFieldError(input, messages[0]);
            });
        }
        toast.error(err.message);
        if (err.data?.redirect || (err.message && (err.message.toLowerCase().includes('already signed') || err.message.toLowerCase().includes('already authenticated')))) {
            setTimeout(() => {
                window.location.href = err.data?.redirect || '/dashboard';
            }, 2500);
        }
        submitBtn.classList.remove('is-loading');
        submitBtn.disabled = false;
    }
});
</script>
