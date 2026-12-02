{{--
    Client-side twin of Password::defaults() (AppServiceProvider): 8-64 chars with an
    uppercase, a lowercase, a number and a symbol. Use it as rules="required|strong_password".
--}}
@pushOnce('scripts')
    <script>
        (function () {
            var message = @json(trans('shop::app.customers.auth.password-rule'));

            function register() {
                if (! window.defineRule) {
                    return;
                }

                window.defineRule('strong_password', function (value) {
                    if (! value) {
                        return true;
                    }

                    var ok = value.length >= 8 && value.length <= 64
                        && /[a-z]/.test(value) && /[A-Z]/.test(value)
                        && /\d/.test(value) && /[^A-Za-z0-9]/.test(value);

                    return ok || message;
                });
            }

            register();
            window.addEventListener('load', register);
        })();
    </script>
@endPushOnce
