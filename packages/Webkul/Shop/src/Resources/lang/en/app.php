<?php

return [
    'customers' => [
        'auth' => [
            'login' => [
                'title'    => 'Your templates, one click away.',
                'subtitle' => 'Sign in to download your purchases and track your orders.',
                'loading'  => 'Signing in…',
                'success'  => 'Welcome!',
                'terminal' => [
                    '$ phpeitor login',
                    '→ Checking credentials…',
                    '✓ Your downloads are waiting',
                ],
                'benefits' => [
                    'Your downloadable products always available in your account',
                    'Order history and invoices in one place',
                    'Secure payments with card, Yape or PayPal',
                ],
            ],

            'register' => [
                'title'    => 'Start building faster.',
                'subtitle' => 'Create your free account and get templates ready for your projects.',
                'loading'  => 'Creating your account…',
                'terminal' => [
                    '$ phpeitor create-account',
                    '→ Setting up your space…',
                    '✓ Ready to download your templates',
                ],
                'benefits' => [
                    'Download your products as soon as the payment is confirmed',
                    'Wishlist and product comparison',
                    'Secure payments with card, Yape or PayPal',
                ],
            ],

            'forgot' => [
                'title'    => 'Get back in within minutes.',
                'subtitle' => 'We will email you a secure link so you can create a new password.',
                'loading'  => 'Sending link…',
                'terminal' => [
                    '$ phpeitor recover-access',
                    '→ Generating secure link…',
                    '✓ Check your inbox',
                ],
                'benefits' => [
                    'Enter the email you signed up with',
                    'Open the link we send you (expires in :minutes minutes)',
                    'Create your new password and get back to your downloads',
                ],
                'kicker'       => 'Account recovery',
                'heading'      => 'Forgot your password?',
                'lead'         => 'Enter your account email and we will send you a link to create a new one.',
                'submit'       => 'Send link',
                'back'         => 'Back to sign in',
                'remembered'   => 'Remembered it?',
                'sent-kicker'  => 'Email sent',
                'sent-title'   => 'Check your email',
                'sent-text'    => 'If :email has an account, you will receive a link to create a new password.',
                'sent-text-generic' => 'If that email has an account, you will receive a link to create a new password.',
                'throttled'    => 'We sent you a link recently. Check your inbox or wait a minute to request another.',
                'expires'      => 'The link expires in :minutes minutes.',
                'tip-spam'     => 'Not seeing it? Check your spam or promotions folders.',
                'resend'       => 'Resend link',
                'resend-in'    => 'Resend in :s s',
                'other-email'  => 'Use another email',
            ],

            'reset' => [
                'title'    => 'A new password, and you are in.',
                'subtitle' => 'Pick a strong password: your downloads and orders stay protected.',
                'loading'  => 'Saving…',
                'terminal' => [
                    '$ phpeitor new-password',
                    '→ Hashing with bcrypt…',
                    '✓ Access restored',
                ],
                'benefits' => [
                    'Use at least 8 characters',
                    'Mix uppercase, numbers and symbols',
                    'Do not reuse a password from another site',
                ],
                'heading'    => 'Create your new password',
                'lead'       => 'Almost there: type your new password twice to confirm it.',
                'submit'     => 'Save password',
                'back'       => 'Remembered it?',
                'sign-in'    => 'Sign in',
                'rules'      => 'Your password has:',
                'rule-len'   => '8 or more characters',
                'rule-case'  => 'Upper and lower case',
                'rule-num'   => 'At least one number',
                'rule-sym'   => 'At least one symbol',
                'locked'     => 'Padlock open',
                'unlocked'   => 'Password ready',
                'expired'    => 'Link expired? Request a new one',
            ],

            'social' => [
                'connecting'      => 'Connecting to :provider…',
                'connecting-text' => 'Pick your account on the :provider screen. You will come back here automatically.',
                'slow'            => 'Taking too long?',
                'cancel'          => 'Cancel',
                'signed-with'     => 'Signed in with :provider',
                'hello'           => 'Hi, :name!',
                'hello-guest'     => 'Hi!',
                'step-verified'   => ':provider account verified',
                'step-session'    => 'Signed in to Metadatape',
                'step-profile'    => 'Opening your profile…',
                'step-back'       => 'Taking you back…',
                'go-now'          => 'Go now',
                'error'           => 'Signing in with :provider did not finish. Try again or use your email.',
                'providers'       => [
                    'google'          => 'Google',
                    'github'          => 'GitHub',
                    'facebook'        => 'Facebook',
                    'twitter'         => 'X (Twitter)',
                    'linkedin-openid' => 'LinkedIn',
                ],
            ],

            'categories'    => 'Store categories',
            'chips'         => ['Admin Templates', 'UI Templates', 'SaaS', 'eCommerce'],
            'secure-note'   => 'Encrypted connection · Your data is protected',
            'or-continue'   => 'or continue with',
            'show-password' => 'Show password',
            'hide-password' => 'Hide password',
            'caps-lock'     => 'Caps Lock is on',
            'too-many'      => 'Too many attempts. Try again in :minutes min.',
            'password-rule' => 'Use 8 to 64 characters, with an uppercase letter, a lowercase letter, a number and a symbol.',
            'strength-hint' => 'Use 8 or more characters, with uppercase, numbers and symbols.',
            'strength'      => ['', 'Very weak', 'Weak', 'Good', 'Strong'],
            'match-ok'      => 'Passwords match',
            'match-bad'     => 'Passwords do not match',
        ],

        'forgot-password' => [
            'already-sent' => 'Already Password Reset Mail Sent.',
            'back' => 'Back to sign In ?',
            'bagisto' => 'Bagisto',
            'email' => 'Email',
            'email-not-exist' => 'We cannot find a user with that email address.',
            'footer' => '© Copyright 2019 - :current_year, Webkul Software (Registered in India). All rights reserved.',
            'forgot-password-text' => 'If you forgot your password, recover it by entering your email address.',
            'page-title' => 'Forgot your password ?',
            'reset-link-sent' => 'We have e-mailed your reset password link.',
            'sign-in-button' => 'Sign In',
            'submit' => 'Reset Password',
            'title' => 'Recover Password',
        ],

        'reset-password' => [
            'back-link-title' => 'Back to Sign In',
            'bagisto' => 'Bagisto',
            'confirm-password' => 'Confirm Password',
            'email' => 'Registered Email',
            'footer' => '© Copyright 2019 - :current_year, Webkul Software (Registered in India). All rights reserved.',
            'password' => 'Password',
            'submit-btn-title' => 'Reset Password',
            'title' => 'Reset Password',
        ],

        'login-form' => [
            'bagisto' => 'Bagisto',
            'button-title' => 'Sign In',
            'create-your-account' => 'Create your account',
            'email' => 'Email',
            'footer' => '© Copyright 2019 - :current_year, Webkul Software (Registered in India). All rights reserved.',
            'forgot-pass' => 'Forgot Password?',
            'form-login-text' => 'If you have an account, sign in with your email address.',
            'invalid-credentials' => 'Please check your credentials and try again.',
            'new-customer' => 'New customer?',
            'not-activated' => 'Your activation seeks admin approval',
            'page-title' => 'Customer Login',
            'password' => 'Password',
            'show-password' => 'Show Password',
            'title' => 'Sign In',
            'verify-first' => 'Verify your email account first.',
        ],

        'signup-form' => [
            'account-exists' => 'Already have an account ?',
            'bagisto' => 'Bagisto',
            'button-title' => 'Register',
            'click-here' => 'Click Here',
            'confirm-pass' => 'Confirm Password',
            'email' => 'Email',
            'first-name' => 'First Name',
            'footer' => '© Copyright 2019 - :current_year, Webkul Software (Registered in India). All rights reserved.',
            'form-signup-text' => 'If you are new to our store, we glad to have you as member.',
            'last-name' => 'Last Name',
            'page-title' => 'Become User',
            'password' => 'Password',
            'sign-in-button' => 'Sign In',
            'subscribe-to-newsletter' => 'Subscribe to newsletter',
            'success' => 'Account created successfully.',
            'success-verify' => 'Account created successfully, an e-mail has been sent for verification.',
            'terms-conditions' => ' Terms & Conditions',
            'verification-not-sent' => 'Error! Problem in sending verification email, please try again later.',
            'verification-sent' => 'Verification email sent',
            'verified' => 'Your account has been verified, try to login now.',
            'verify-failed' => 'We cannot verify your mail account.',
        ],

        'account' => [
            'home' => 'Home',

            'profile' => [
                'index' => [
                    'delete' => 'Delete',
                    'delete-failed' => 'Error encountered while deleting customer.',
                    'delete-profile' => 'Delete Profile',
                    'delete-success' => 'Customer deleted successfully',
                    'dob' => 'Date of Birth',
                    'edit' => 'Edit',
                    'edit-success' => 'Profile Updated Successfully',
                    'email' => 'Email',
                    'enter-password' => 'Enter Your password',
                    'first-name' => 'First Name',
                    'gender' => 'Gender',
                    'last-name' => 'Last Name',
                    'order-pending' => 'Cannot delete customer account because some Order(s) are pending or processing state.',
                    'title' => 'Profile',
                    'unmatched' => 'The old password does not match.',
                    'wrong-password' => 'Wrong Password !',
                ],

                'edit' => [
                    'confirm-password' => 'Confirm Password',
                    'current-password' => 'Current Password',
                    'dob' => 'Date of Birth',
                    'edit' => 'Edit',
                    'edit-profile' => 'Edit Profile',
                    'email' => 'Email',
                    'female' => 'Female',
                    'first-name' => 'First Name',
                    'gender' => 'Gender',
                    'last-name' => 'Last Name',
                    'male' => 'Male',
                    'new-password' => 'New Password',
                    'other' => 'Other',
                    'phone' => 'Phone',
                    'save' => 'Save',
                    'subscribe-to-newsletter' => 'Subscribe to newsletter',
                ],
            ],

            'addresses' => [
                'index' => [
                    'add-address' => 'Add Address',
                    'create-success' => 'Address have been successfully added.',
                    'default-address' => 'Default Address',
                    'default-delete' => 'Default address cannot be changed.',
                    'delete' => 'Delete',
                    'delete-success' => 'Address successfully deleted',
                    'edit' => 'Edit',
                    'edit-success' => 'Address updated successfully.',
                    'empty-address' => 'You have not added an address to your account yet.',
                    'security-warning' => 'Suspicious activity found!!!',
                    'set-as-default' => 'Set as Default',
                    'title' => 'Address',
                    'update-success' => 'Address have been updated successfully.',
                ],

                'create' => [
                    'add-address' => 'Add Address',
                    'city' => 'City',
                    'company-name' => 'Company Name',
                    'country' => 'Country',
                    'email' => 'Email',
                    'first-name' => 'First Name',
                    'last-name' => 'Last Name',
                    'phone' => 'Phone',
                    'post-code' => 'Post Code',
                    'save' => 'Save',
                    'select-country' => 'Select Country',
                    'set-as-default' => 'Set as Default',
                    'state' => 'State',
                    'street-address' => 'Street Address',
                    'title' => 'Address',
                    'vat-id' => 'Tax ID',
                ],

                'edit' => [
                    'city' => 'City',
                    'company-name' => 'Company Name',
                    'country' => 'Country',
                    'edit' => 'Edit',
                    'email' => 'Email',
                    'first-name' => 'First Name',
                    'last-name' => 'Last Name',
                    'phone' => 'Phone',
                    'post-code' => 'Post Code',
                    'select-country' => 'Select Country',
                    'state' => 'State',
                    'street-address' => 'Street Address',
                    'title' => 'Address',
                    'update-btn' => 'Update',
                    'vat-id' => 'Tax ID',
                ],
            ],

            'orders' => [
                'action' => 'Action',
                'action-view' => 'View',
                'empty-order' => 'You have not ordered any product yet',
                'order' => 'Order',
                'order-date' => 'Order Date',
                'order-id' => 'Order ID',
                'subtotal' => 'Subtotal',
                'title' => 'Orders',
                'total' => 'Total',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'canceled' => 'Canceled',
                        'closed' => 'Closed',
                        'completed' => 'Completed',
                        'fraud' => 'Fraud',
                        'pending' => 'Pending',
                        'pending-payment' => 'Pending Payment',
                        'processing' => 'Processing',
                    ],
                ],

                'view' => [
                    'billing-address' => 'Billing Address',
                    'cancel-btn-title' => 'Cancel',
                    'cancel-confirm-msg' => 'Are you sure you want to cancel this order ?',
                    'cancel-error' => 'Your order can not be canceled.',
                    'cancel-success' => 'Your order has been canceled',
                    'contact' => 'Contact',
                    'item-invoiced' => 'Item Invoiced',
                    'item-refunded' => 'Item Refunded',
                    'item-shipped' => 'Item Shipped',
                    'item-ordered' => 'Item Ordered',
                    'order-id' => 'Order Id',
                    'page-title' => 'Order #:order_id',
                    'payment-method' => 'Payment Method',
                    'reorder-btn-title' => 'Reorder',
                    'shipping-address' => 'Shipping Address',
                    'shipping-method' => 'Shipping Method',
                    'shipping-and-payment' => 'Shipping & Payment Details',
                    'status' => 'Status',
                    'title' => 'View',
                    'total' => 'Total',

                    'information' => [
                        'discount' => 'Discount',
                        'excl-tax' => 'Excl Tax:',
                        'grand-total' => 'Grand Total',
                        'info' => 'Information',
                        'item-canceled' => 'Canceled (:qty_canceled)',
                        'item-refunded' => 'Refunded (:qty_refunded)',
                        'invoiced-item' => 'Invoiced (:qty_invoiced)',
                        'item-shipped' => 'shipped (:qty_shipped)',
                        'item-status' => 'Item Status',
                        'ordered-item' => 'Ordered (:qty_ordered)',
                        'placed-on' => 'Placed On',
                        'price' => 'Price',
                        'product-name' => 'Name',
                        'shipping-handling' => 'Shipping & Handling',
                        'shipping-handling-excl-tax' => 'Shipping & Handling (Excl. Tax)',
                        'shipping-handling-incl-tax' => 'Shipping & Handling (Incl. Tax)',
                        'sku' => 'SKU',
                        'subtotal' => 'Subtotal',
                        'subtotal-excl-tax' => 'Subtotal (Excl. Tax)',
                        'subtotal-incl-tax' => 'Subtotal (Incl. Tax)',
                        'order-summary' => 'Order Summary',
                        'tax' => 'Tax',
                        'tax-amount' => 'Tax Amount',
                        'tax-percent' => 'Tax Percent',
                        'total-due' => 'Total Due',
                        'total-paid' => 'Total Paid',
                        'total-refunded' => 'Total Refunded',
                    ],

                    'invoices' => [
                        'discount' => 'Discount',
                        'excl-tax' => 'Excl Tax:',
                        'grand-total' => 'Grand Total',
                        'individual-invoice' => 'Invoice #:invoice_id',
                        'invoices' => 'Invoices',
                        'price' => 'Price',
                        'print' => 'Print',
                        'product-name' => 'Name',
                        'products-ordered' => 'Products Ordered',
                        'qty' => 'Qty',
                        'shipping-handling-excl-tax' => 'Shipping & Handling (Excl. Tax)',
                        'shipping-handling-incl-tax' => 'Shipping & Handling (Incl. Tax)',
                        'shipping-handling' => 'Shipping & Handling',
                        'sku' => 'SKU',
                        'subtotal-excl-tax' => 'Subtotal (Excl. Tax)',
                        'subtotal-incl-tax' => 'Subtotal (Incl. Tax)',
                        'subtotal' => 'Subtotal',
                        'tax' => 'Tax',
                        'tax-amount' => 'Tax Amount',
                    ],

                    'shipments' => [
                        'individual-shipment' => 'Shipment #:shipment_id',
                        'product-name' => 'Name',
                        'qty' => 'Qty',
                        'shipments' => 'Shipments',
                        'sku' => 'SKU',
                        'subtotal' => 'Subtotal',
                        'tracking-number' => 'Tracking Number',
                    ],

                    'refunds' => [
                        'adjustment-fee' => 'Adjustment Fee',
                        'adjustment-refund' => 'Adjustment Refund',
                        'discount' => 'Discount',
                        'grand-total' => 'Grand Total',
                        'individual-refund' => 'Refund #:refund_id',
                        'no-result-found' => 'We could not find any records.',
                        'order-summary' => 'Order Summary',
                        'price' => 'Price',
                        'product-name' => 'Name',
                        'qty' => 'Qty',
                        'refunds' => 'Refunds',
                        'shipping-handling' => 'Shipping & Handling',
                        'shipping-handling-excl-tax' => 'Shipping & Handling (Excl. Tax)',
                        'shipping-handling-incl-tax' => 'Shipping & Handling (Incl. Tax)',
                        'sku' => 'SKU',
                        'subtotal' => 'Subtotal',
                        'subtotal-excl-tax' => 'Subtotal (Excl. Tax)',
                        'subtotal-incl-tax' => 'Subtotal (Incl. Tax)',
                        'tax' => 'Tax',
                        'tax-amount' => 'Tax Amount',
                    ],
                ],

                'invoice-pdf' => [
                    'bank-details' => 'Bank Details',
                    'bill-to' => 'Bill to',
                    'contact-number' => 'Contact Number',
                    'contact' => 'Contact',
                    'date' => 'Invoice Date',
                    'discount' => 'Discount',
                    'excl-tax' => 'Excl. Tax:',
                    'grand-total' => 'Grand Total',
                    'invoice-id' => 'Invoice ID',
                    'invoice' => 'Invoice',
                    'order-date' => 'Order Date',
                    'order-id' => 'Order ID',
                    'payment-method' => 'Payment Method',
                    'payment-terms' => 'Payment Terms',
                    'price' => 'Price',
                    'product-name' => 'Product Name',
                    'qty' => 'Quantity',
                    'ship-to' => 'Ship to',
                    'shipping-handling-excl-tax' => 'Shipping Handling (Excl. Tax)',
                    'shipping-handling-incl-tax' => 'Shipping Handling (Incl. Tax)',
                    'shipping-handling' => 'Shipping Handling',
                    'shipping-method' => 'Shipping Method',
                    'sku' => 'SKU',
                    'subtotal-excl-tax' => 'Subtotal (Excl. Tax)',
                    'subtotal-incl-tax' => 'Subtotal (Incl. Tax)',
                    'subtotal' => 'Subtotal',
                    'tax-amount' => 'Tax Amount',
                    'tax' => 'Tax',
                    'vat-number' => 'Vat Number',
                ],
            ],

            'reviews' => [
                'empty-review' => 'You have not reviewed any product yet',
                'title' => 'Reviews',
            ],

            'downloadable-products' => [
                'available' => 'Available',
                'completed' => 'Completed',
                'date' => 'Date',
                'download-error' => 'Download link has been expired.',
                'empty-product' => 'You don’t have a product to download',
                'expired' => 'Expired',
                'name' => 'Downloadable Products',
                'orderId' => 'Order Id',
                'payment-error' => 'Payment has not been done for this download.',
                'pending' => 'Pending',
                'records-found' => 'Record(s) found',
                'remaining-downloads' => 'Remaining Downloads',
                'status' => 'Status',
                'title' => 'Title',
            ],

            'wishlist' => [
                'color' => 'Color',
                'delete-all' => 'Delete All',
                'empty' => 'No products were added to the wishlist page.',
                'move-to-cart' => 'Move To Cart',
                'moved' => 'Item successfully moved To cart',
                'moved-success' => 'Item Successfully Moved to Cart',
                'page-title' => 'Wishlist',
                'product-removed' => 'Product Is No More Available As Removed By Admin',
                'profile' => 'Profile',
                'remove' => 'Remove',
                'remove-all-success' => 'All the items from your wishlist have been removed',
                'remove-fail' => 'Item Cannot Be Removed From Wishlist',
                'removed' => 'Item Successfully Removed From Wishlist',
                'see-details' => 'See Details',
                'success' => 'Item Successfully Added To Wishlist',
                'title' => 'Wishlist',
            ],

            'gdpr' => [
                'create-success' => 'Request created successfully',
                'revoked-successfully' => 'Request revoked successfully',
                'success-verify' => 'Success! Verification email has been sent.',
                'success-verify-email-unsent' => 'Success! Verification email has not been sent.',
                'unable-to-sent' => 'Unable to sent email.',

                'index' => [
                    'create-btn' => 'Create Request',
                    'html' => 'HTML',
                    'pdf' => 'PDF',
                    'title' => 'GDPR Data Requests',

                    'modal' => [
                        'message' => 'Message',
                        'save' => 'Save',
                        'title' => 'Create New Request',

                        'type' => [
                            'choose' => 'Choose',
                            'delete' => 'Delete',
                            'title' => 'Type',
                            'update' => 'Update',
                        ],
                    ],

                    'datagrid' => [
                        'completed' => 'Completed',
                        'date' => 'Date',
                        'declined' => 'Declined',
                        'delete' => 'Delete',
                        'id' => 'ID',
                        'message' => 'Message',
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'revoke-btn' => 'Revoke',
                        'revoked' => 'Revoked',
                        'status' => 'Status',
                        'type' => 'Type',
                        'update' => 'Update',
                    ],
                ],

                'pdf' => [
                    'title' => 'Default Store View',

                    'account-info' => [
                        'dob' => 'Date of Birth',
                        'email' => 'Email',
                        'first-name' => 'First Name',
                        'gender' => 'Gender',
                        'last-name' => 'Last Name',
                        'phone' => 'Phone',
                        'title' => 'Account Information',
                    ],

                    'address-info' => [
                        'address' => 'Address',
                        'address1' => 'Address 1',
                        'address2' => 'Address 2',
                        'city' => 'City',
                        'company' => 'Company',
                        'country' => 'Country',
                        'first-name' => 'First Name',
                        'last-name' => 'Last Name',
                        'phone' => 'Phone',
                        'postcode' => 'Postcode',
                        'state' => 'State',
                        'title' => 'Address Information',
                        'vat-id' => 'Tax ID',
                    ],

                    'order-info' => [
                        'amount' => 'Amount',
                        'order-id' => 'Order ID',
                        'product-name' => 'Product Name',
                        'qty' => 'Quantity',
                        'shipping' => 'Shipping',
                        'sku' => 'SKU',
                        'status' => 'Status',
                        'title' => 'Order Information',
                        'type' => 'Type',
                    ],
                ],
            ],
        ],
    ],

    'components' => [
        'accordion' => [
            'default-content' => 'Default Content',
            'default-header' => 'Default Header',
        ],

        'drawer' => [
            'default-toggle' => 'Default Toggle',
        ],

        'media' => [
            'index' => [
                'add-attachments' => 'Add attachments',
                'add-image' => 'Add Image/Video',
            ],
        ],

        'layouts' => [
            'header' => [
                'desktop' => [
                    'top' => [
                        'default-locale' => 'Default locale',
                    ],

                    'bottom' => [
                        'all' => 'All',
                        'back-button' => 'Back to Main Menu',
                        'bagisto' => 'Bagisto',
                        'categories' => 'Categories',
                        'compare' => 'Compare',
                        'dropdown-text' => 'Manage Cart, Orders & Wishlist',
                        'logout' => 'Logout',
                        'orders' => 'Orders',
                        'profile' => 'Profile',
                        'search' => 'Search',
                        'search-text' => 'Search products here',
                        'sign-in' => 'Sign In',
                        'sign-up' => 'Sign Up',
                        'submit' => 'Submit',
                        'welcome' => 'Welcome',
                        'welcome-guest' => 'Welcome Guest',
                        'wishlist' => 'Wishlist',
                    ],
                ],

                'mobile' => [
                    'account' => 'Account',
                    'back-button' => 'Back to Main Menu',
                    'bagisto' => 'Bagisto',
                    'compare' => 'Compare',
                    'currencies' => 'Currencies',
                    'dropdown-text' => 'Manage Cart, Orders & Wishlist',
                    'locales' => 'Locales',
                    'login' => 'Sign up or Login',
                    'logout' => 'Logout',
                    'orders' => 'Orders',
                    'profile' => 'Profile',
                    'search' => 'Search',
                    'search-text' => 'Search products here',
                    'sign-in' => 'Sign In',
                    'sign-up' => 'Sign Up',
                    'welcome' => 'Welcome',
                    'welcome-guest' => 'Welcome Guest',
                    'wishlist' => 'Wishlist',
                ],
            ],

            'footer' => [
                'about-us' => 'About Us',
                'contact-us' => 'Contact Us',
                'currency' => 'Currency',
                'customer-service' => 'Customer Service',
                'email' => 'Email',
                'footer-content' => 'Footer Content',
                'footer-text' => '© Copyright 2019 - :current_year, Webkul Software (Registered in India). All rights reserved.',
                'locale' => 'Locale',
                'newsletter-text' => 'Get Ready for our Fun Newsletter!',
                'order-return' => 'Order and Returns',
                'payment-policy' => 'Payment Policy',
                'privacy-cookies-policy' => 'Privacy and Cookies Policy',
                'shipping-policy' => 'Shipping Policy',
                'subscribe' => 'Subscribe',
                'subscribe-newsletter' => 'Subscribe Newsletter',
                'subscribe-stay-touch' => 'Subscribe to stay in touch.',
                'whats-new' => 'What’s New',
            ],

            'cookie' => [
                'index' => [
                    'privacy-policy' => 'Privacy Policy',
                    'reject' => 'Reject',
                    'accept' => 'Accept',
                    'learn-more-and-customize' => 'Learn More and Customize',
                ],

                'consent' => [
                    'your-cookie-consent-preferences' => 'Your Cookie Consent Preferences',
                    'save-and-continue' => 'Save and Continue',
                    'strictly-necessary' => 'Strictly Necessary',
                    'basic-interactions' => 'Basic Interactions and Functionalities',
                    'experience-enhancement' => 'Experience enhancement',
                    'measurements' => 'Measurements',
                    'targeting-and-advertising' => 'Targeting and Advertising',
                ],
            ],
        ],

        'datagrid' => [
            'toolbar' => [
                'length-of' => ':length of',
                'results' => ':total Results',
                'selected' => ':total Selected',

                'mass-actions' => [
                    'must-select-a-mass-action' => 'You must select a mass action.',
                    'must-select-a-mass-action-option' => 'You must select a mass action\'s option.',
                    'no-records-selected' => 'No records have been selected.',
                    'select-action' => 'Select Action',
                ],

                'search' => [
                    'title' => 'Search',
                ],

                'filter' => [
                    'apply-filter' => 'Apply Filters',
                    'title' => 'Filter',

                    'dropdown' => [
                        'select' => 'Select',

                        'searchable' => [
                            'at-least-two-chars' => 'Type at-least 2 characters...',
                            'no-results' => 'No result found...',
                        ],
                    ],

                    'custom-filters' => [
                        'clear-all' => 'Clear All',
                    ],
                ],
            ],

            'table' => [
                'actions' => 'Actions',
                'next-page' => 'Next Page',
                'no-records-available' => 'No Records Available.',
                'of' => 'of :total entries',
                'page-navigation' => 'Page Navigation',
                'page-number' => 'Page Number',
                'previous-page' => 'Previous Page',
                'showing' => 'Showing :firstItem',
                'to' => 'to :lastItem',
            ],
        ],

        'modal' => [
            'default-content' => 'Default Content',
            'default-header' => 'Default Header',

            'confirm' => [
                'agree-btn' => 'Agree',
                'disagree-btn' => 'Disagree',
                'message' => 'Are you sure you want to perform this action?',
                'title' => 'Are you sure?',
            ],
        ],

        'products' => [
            'card' => [
                'add-to-cart' => 'Add To Cart',
                'add-to-compare' => 'Add To Compare',
                'add-to-compare-success' => 'Item added successfully to compare list.',
                'add-to-wishlist' => 'Add To Wishlist',
                'already-in-compare' => 'Item is already added to compare list.',
                'new' => 'New',
                'review-description' => 'Be the first to review this product',
                'sale' => 'Sale',
            ],

            'carousel' => [
                'next' => 'Next',
                'previous' => 'Previous',
                'view-all' => 'View All',
            ],

            'ratings' => [
                'title' => 'Ratings',
            ],
        ],

        'range-slider' => [
            'max-range' => 'Max Range',
            'min-range' => 'Min Range',
            'range' => 'Range:',
        ],

        'carousel' => [
            'image-slide' => 'Image Slide',
            'next' => 'Next',
            'previous' => 'Previous',
        ],

        'quantity-changer' => [
            'decrease-quantity' => 'Decrease Quantity',
            'increase-quantity' => 'Increase Quantity',
        ],
    ],

    'products' => [
        'prices' => [
            'grouped' => [
                'starting-at' => 'Starting at',
            ],

            'configurable' => [
                'as-low-as' => 'As low as',
            ],
        ],

        'sort-by' => [
            'title' => 'Sort By',
        ],

        'view' => [
            'type' => [
                'simple' => [
                    'customizable-options' => [
                        'none' => 'None',
                        'total-amount' => 'Total Amount',
                    ],
                ],

                'configurable' => [
                    'select-options' => 'Please select an option',
                    'select-above-options' => 'Please select above options',
                ],

                'bundle' => [
                    'none' => 'None',
                    'total-amount' => 'Total Amount',
                ],

                'downloadable' => [
                    'links' => 'Links',
                    'sample' => 'Sample',
                    'samples' => 'Samples',
                ],

                'grouped' => [
                    'name' => 'Name',
                ],

                'booking' => [
                    'location' => 'Location',
                    'view-on-map' => 'View on Map',

                    'default' => [
                        'slot-duration-in-minutes' => ':minutes Minutes',
                        'slot-duration' => 'Slot Duration',
                    ],

                    'appointment' => [
                        'closed' => 'Closed',
                        'see-details' => 'See Details',
                        'slot-duration' => 'Slot Duration',
                        'slot-duration-in-minutes' => ':minutes Minutes',
                        'today-availability' => 'Today Availability',
                    ],

                    'event' => [
                        'book-your-ticket' => 'Book Your Ticket',
                        'title' => 'Event on :',
                    ],

                    'rental' => [
                        'choose-rent-option' => 'Choose Rent Option',
                        'daily-basis' => 'Daily Basis',
                        'from' => 'From',
                        'hourly-basis' => 'Hourly Basis',
                        'rent-an-item' => 'Rent an Item',
                        'select-date' => 'Select date',
                        'select-rent-time' => 'Select Rent Time',
                        'select-slot' => 'Select Slot',
                        'select-time-slot' => 'Select Time Slot',
                        'slot' => 'Slot',
                        'no-slots-available' => 'No slots available',
                        'to' => 'To',
                    ],

                    'table' => [
                        'book-a-table' => 'Book a Table',
                        'closed' => 'Closed',
                        'slot-duration' => 'Slot Duration',
                        'slot-duration-in-minutes' => ':minutes Minutes',
                        'slots-for-all-days' => 'Show for all days',
                        'special-notes' => 'Special Request/Notes',
                        'today-availability' => 'Today Availability',
                    ],

                    'slots' => [
                        'book-an-appointment' => 'Book an Appointment',
                        'date' => 'Date',
                        'no-slots-available' => 'No slots available',
                        'select-slot' => 'Select Slot',
                        'title' => 'Slot',
                    ],
                ],
            ],

            'gallery' => [
                'product-image' => 'Product Image',
                'thumbnail-image' => 'Thumbnail Image',
            ],

            'reviews' => [
                'attachments' => 'Attachments',
                'cancel' => 'Cancel',
                'comment' => 'Comment',
                'customer-review' => 'Customer Reviews',
                'empty-review' => 'No Review found, Be the first to review this product',
                'failed-to-upload' => 'The image failed to upload',
                'load-more' => 'Load More',
                'name' => 'Name',
                'rating' => 'Rating',
                'ratings' => 'Ratings',
                'submit-review' => 'Submit Review',
                'success' => 'Review submitted successfully.',
                'title' => 'Title',
                'translate' => 'Translate',
                'translating' => 'Translating...',
                'write-a-review' => 'Write a Review',
            ],

            'add-to-cart' => 'Add To Cart',
            'add-to-compare' => 'Product added in compare.',
            'add-to-wishlist' => 'Add To Wishlist',
            'additional-information' => 'Additional Information',
            'already-in-compare' => 'Product is already added in compare.',
            'buy-now' => 'Buy Now',
            'compare' => 'Compare',
            'description' => 'Description',
            'related-product-title' => 'Related Products',
            'review' => 'Reviews',
            'tax-inclusive' => 'Inclusive of all taxes',
            'up-sell-title' => 'We found other products you might like!',
        ],

        'type' => [
            'abstract' => [
                'offers' => 'Buy :qty for :price each and save :discount',
            ],
        ],

        'booking' => [
            'closed' => 'Closed',

            'cart' => [
                'booking-from' => 'Booking From',
                'booking-till' => 'Booking Till',
                'daily' => 'Daily Basis',
                'event-from' => 'Event From',
                'event-ticket' => 'Event Ticket',
                'event-till' => 'Event Till',
                'hourly' => 'Hourly Basis',

                'integrity' => [
                    'event' => [
                        'expired' => 'This event has been expired.',
                    ],

                    'missing_options' => 'Options are missing for this product.',
                    'inventory_warning' => 'The requested quantity is not available, please try again later.',
                    'select_hourly_duration' => 'Select a slot duration of one hour.',
                ],

                'rent-from' => 'Rent From',
                'rent-till' => 'Rent Till',
                'rent-type' => 'Rent Type',
                'renting_type' => 'Rent Type',
                'special-note' => 'Special Request/Notes',
            ],

            'per-ticket-price' => ':price Per Ticket',
        ],
    ],

    'categories' => [
        'filters' => [
            'clear-all' => 'Clear All',
            'filter' => 'Filter',
            'filters' => 'Filters:',

            'search' => [
                'load-more' => 'Load More',
                'loading' => 'Loading...',
                'no-options-available' => 'No options available.',
                'results-info' => 'Showing :currentCount of :totalCount options',
                'title' => 'Search',
            ],

            'sort' => 'Sort',
        ],

        'toolbar' => [
            'grid' => 'Grid',
            'list' => 'List',
            'show' => 'Show',
        ],

        'view' => [
            'empty' => 'No products available in this category',
            'load-more' => 'Load More',
        ],
    ],

    'search' => [
        'title' => 'Results for «:query»',
        'suggest' => 'Search instead for',
        'results' => 'Search results',

        'images' => [
            'index' => [
                'only-images-allowed' => 'Only images (.jpeg, .jpg, .png, ..) are allowed.',
                'search' => 'Search',
                'size-limit-error' => 'Size Limit Error',
                'something-went-wrong' => 'Something went wrong, please try again later.',
            ],

            'results' => [
                'analyzed-keywords' => 'Analyzed Keywords:',
            ],
        ],
    ],

    'compare' => [
        'already-added' => 'Item is already added to compare list',
        'delete-all' => 'Delete All',
        'empty-text' => 'You have no items in your compare list',
        'item-add-success' => 'Item added successfully to compare list',
        'product-compare' => 'Product Compare',
        'remove-all-success' => 'All items removed successfully.',
        'remove-error' => 'Something went wrong, please try again later.',
        'remove-success' => 'Item removed successfully.',
        'title' => 'Product Compare',

        'ux' => [
            'kicker'         => 'Compare',
            'subtitle'       => '{1} 1 product side by side|[2,*] :count products side by side',
            'product'        => 'Product',
            'price'          => 'Price',
            'rating'         => 'Rating',
            'availability'   => 'Availability',
            'available'      => 'In stock',
            'unavailable'    => 'Out of stock',
            'best-price'     => 'Best price',
            'no-reviews'     => 'No reviews',
            'reviews'        => 'reviews',
            'add-to-cart'    => 'Add to cart',
            'adding'         => 'Adding…',
            'added'          => 'In your cart',
            'remove'         => 'Remove :name from comparison',
            'view-more'      => 'Show all',
            'view-less'      => 'Show less',
            'add-more-title' => 'Add another product',
            'add-more-text'  => 'Tap ⇄ on any template to add it here.',
            'explore'        => 'Browse templates',
            'empty-title'    => 'Nothing to compare yet',
            'empty-text'     => 'Tap the ⇄ icon on any template and it will show up here, side by side with the rest.',
            'popular'        => 'Start with',
            'scroll-hint'    => 'Swipe to see more products',
        ],
    ],

    'checkout' => [
        'success' => [
            'info' => 'We will email you, your order details and tracking information',
            'order-id-info' => 'Your order id is #:order_id',
            'thanks' => 'Thank you for your order!',
            'title' => 'Order successfully placed',
        ],

        'cart' => [
            'continue-to-checkout' => 'Continue to Checkout',
            'illegal' => 'Quantity cannot be lesser than one.',
            'inactive' => 'The item has been deactivated and subsequently removed from the cart.',
            'inactive-add' => 'Inactive item cannot be added to cart.',
            'inventory-warning' => 'The requested quantity is not available, please try again later.',
            'item-add-to-cart' => 'Item Added Successfully',
            'minimum-order-message' => 'Minimum order amount is',
            'missing-fields' => 'Some required fields missing for this product.',
            'missing-options' => 'Options are missing for this product.',
            'paypal-payment-cancelled' => 'Paypal payment has been cancelled.',
            'qty-missing' => 'At least one product should have more than 1 quantity.',
            'return-to-shop' => 'Return To Shop',
            'rule-applied' => 'Cart rule applied',
            'select-hourly-duration' => 'Select a slot duration of one hour.',
            'success-remove' => 'Item is successfully removed from the cart.',
            'suspended-account-message' => 'Your account has been suspended.',

            'index' => [
                'bagisto' => 'Bagisto',
                'cart' => 'Cart',
                'continue-shopping' => 'Continue Shopping',
                'empty-product' => 'You don’t have a product in your cart.',
                'excl-tax' => 'Excl. Tax:',
                'home' => 'Home',
                'items-selected' => ':count Items Selected',
                'move-to-wishlist' => 'Move To Wishlist',
                'move-to-wishlist-success' => 'Selected items successfully moved to wishlist.',
                'price' => 'Price',
                'product-name' => 'Product Name',
                'quantity' => 'Quantity',
                'quantity-update' => 'Quantity updated successfully',
                'remove' => 'Remove',
                'remove-selected-success' => 'Selected items successfully removed from cart.',
                'see-details' => 'See Details',
                'select-all' => 'Select All',
                'select-cart-item' => 'Select Cart Item',
                'tax' => 'Tax',
                'total' => 'Total',
                'update-cart' => 'Update Cart',
                'view-cart' => 'View Cart',

                'cross-sell' => [
                    'title' => 'More choices',
                ],
            ],

            'mini-cart' => [
                'continue-to-checkout' => 'Continue to Checkout',
                'empty-cart' => 'Your cart is empty',
                'excl-tax' => 'Excl. Tax:',
                'offer-on-orders' => 'Get Up To 40% OFF on your 1st order',
                'remove' => 'Remove',
                'see-details' => 'See Details',
                'shopping-cart' => 'Shopping Cart',
                'subtotal' => 'Subtotal',
                'view-cart' => 'View Cart',
            ],

            'summary' => [
                'cart-summary' => 'Cart Summary',
                'delivery-charges' => 'Delivery Charges',
                'delivery-charges-excl-tax' => 'Delivery Charges (Excl. Tax)',
                'delivery-charges-incl-tax' => 'Delivery Charges (Incl. Tax)',
                'discount-amount' => 'Discount Amount',
                'grand-total' => 'Grand Total',
                'place-order' => 'Place Order',
                'proceed-to-checkout' => 'Proceed To Checkout',
                'sub-total' => 'Subtotal',
                'sub-total-excl-tax' => 'Subtotal (Excl. Tax)',
                'sub-total-incl-tax' => 'Subtotal (Incl. Tax)',
                'tax' => 'Tax',

                'estimate-shipping' => [
                    'country' => 'Country',
                    'info' => 'Enter your destination to get a shipping and tax estimate.',
                    'postcode' => 'Zip/Postcode',
                    'select-country' => 'Select Country',
                    'select-state' => 'Select State',
                    'state' => 'State',
                    'title' => 'Estimate Shipping and Tax',
                ],
            ],
        ],

        'onepage' => [
            'address' => [
                'add-new' => 'Add new address',
                'add-new-address' => 'Add new address',
                'back' => 'Back',
                'billing-address' => 'Billing Address',
                'check-billing-address' => 'Billing address is missing.',
                'check-shipping-address' => 'Shipping address is missing.',
                'city' => 'City',
                'company-name' => 'Company Name',
                'confirm' => 'Confirm',
                'country' => 'Country',
                'email' => 'Email',
                'first-name' => 'First Name',
                'last-name' => 'Last Name',
                'postcode' => 'Zip/Postcode',
                'proceed' => 'Proceed',
                'same-as-billing' => 'Use same address for shipping?',
                'save' => 'Save',
                'save-address' => 'Save this to address book',
                'select-country' => 'Select Country',
                'select-state' => 'Select State',
                'shipping-address' => 'Shipping Address',
                'state' => 'State',
                'street-address' => 'Street Address',
                'telephone' => 'Telephone',
                'title' => 'Address',
                'vat-id' => 'Tax ID',
            ],

            'index' => [
                'checkout' => 'Checkout',
                'home' => 'Home',
            ],

            'payment' => [
                'payment-method' => 'Payment Method',
            ],

            'shipping' => [
                'shipping-method' => 'Shipping Method',
            ],

            'summary' => [
                'cart-summary' => 'Cart Summary',
                'delivery-charges' => 'Delivery Charges',
                'delivery-charges-excl-tax' => 'Delivery Charges (Excl. Tax)',
                'delivery-charges-incl-tax' => 'Delivery Charges (Incl. Tax)',
                'discount-amount' => 'Discount Amount',
                'excl-tax' => 'Excl. Tax:',
                'grand-total' => 'Grand Total',
                'place-order' => 'Place Order',
                'price_and_qty' => ':price × :qty',
                'processing' => 'Processing',
                'sub-total' => 'Subtotal',
                'sub-total-excl-tax' => 'Subtotal (Excl. Tax)',
                'sub-total-incl-tax' => 'Subtotal (Incl. Tax)',
                'tax' => 'Tax',
            ],
        ],

        'coupon' => [
            'already-applied' => 'Coupon code already applied.',
            'applied' => 'Coupon applied',
            'apply' => 'Apply Coupon',
            'apply-issue' => 'Coupon code can\'t be applied.',
            'button-title' => 'Apply',
            'code' => 'Coupon code',
            'discount' => 'Coupon Discount',
            'enter-your-code' => 'Enter your code',
            'error' => 'Something went wrong',
            'invalid' => 'Coupon code is invalid.',
            'remove' => 'Remove Coupon',
            'subtotal' => 'Subtotal',
            'success-apply' => 'Coupon code applied successfully.',
            'login-required' => 'Sign in or create an account to use this coupon: it is for your first order.',
            'first-order-only' => 'This coupon is for the first order only and your account already has orders.',
            'usage-limit-exceeded' => 'This coupon code has reached its usage limit and is no longer valid.',
        ],

        'login' => [
            'email' => 'Email',
            'password' => 'Password',
            'title' => 'Sign In',
        ],
    ],

    'home' => [
        'contact' => [
            'about' => 'Jot us a note, and we’ll get back to you as quickly as possible',
            'desc' => ' What’s on your mind?',
            'describe-here' => 'Describe Here',
            'email' => 'Email',
            'message' => 'Message',
            'name' => 'Name',
            'phone-number' => 'Phone Number',
            'submit' => 'Submit',
            'title' => 'Contact Us',
        ],

        'index' => [
            'categories-carousel' => 'Categories Carousel',
            'image-carousel' => 'Image Carousel',
            'offer' => 'Get UPTO 40% OFF on your 1st order SHOP NOW',
            'product-carousel' => 'Product Carousel',
            'resend-verify-email' => 'Resend Verification Email',
            'verify-email' => 'Verify your email account',
        ],

        'thanks-for-contact' => 'Thanks for contacting us with your comments and questions. We all respond to you very soon.',
    ],

    'complaint-book' => [
        'create' => [
            'title' => 'Complaints Book',
            'subtitle' => 'In accordance with Peru\'s Consumer Protection Code (Law No. 29571), this business provides a Complaints Book ("Libro de Reclamaciones") for your use. Filing a complaint does not prevent you from pursuing other dispute resolution avenues, nor is it a prerequisite for filing a report with INDECOPI.',
            'response-time-notice' => 'Your complaint or claim will be answered within a maximum of 15 business days.',
            'consumer-section' => '1. Consumer identification',
            'document-type' => 'Document type',
            'document-type-dni' => 'DNI',
            'document-type-ce' => 'Foreigner ID Card',
            'document-type-passport' => 'Passport',
            'document-number' => 'Document number',
            'looking-up' => 'Looking up...',
            'last-name' => 'Last name(s)',
            'first-name' => 'First name(s)',
            'address' => 'Address',
            'phone' => 'Phone',
            'email' => 'Email',
            'good-section' => '2. Good or service identification',
            'good-type' => 'Type of good contracted',
            'good-type-product' => 'Product',
            'good-type-service' => 'Service',
            'good-description' => 'Description of the product or service',
            'claimed-amount' => 'Claimed amount (S/, optional)',
            'claim-section' => '3. Complaint detail and consumer request',
            'type' => 'Type',
            'type-claim' => 'Claim',
            'type-claim-desc' => 'Dissatisfaction related to the products or services.',
            'type-complaint' => 'Complaint',
            'type-complaint-desc' => 'Dissatisfaction not related to the products or services; or discomfort regarding customer service.',
            'detail' => 'Detail',
            'request' => 'Consumer request',
            'accept-privacy' => 'I have read and accept that my data will be processed under the :link, in order to process this complaint.',
            'privacy-policy-link' => 'Privacy Policy',
            'submit' => 'Submit complaint',
            'success' => 'Your complaint was registered with No. :correlative. We will respond within 15 business days to the email you provided.',
            'lookup-not-found' => 'No information was found for the document entered. Please fill in your details manually.',
            'lookup-failed' => 'The document could not be verified right now. Please fill in your details manually.',
            'lookup-unavailable' => 'Automatic verification is not available. Please fill in your details manually.',
            'lookup-too-many' => 'Too many document lookups. Please fill in your details manually.',
            'too-many-attempts' => 'Several complaints were filed from your connection in a short time. Please try again in :minutes minute(s) or email us.',
        ],
    ],

    'partials' => [
        'pagination' => [
            'next-page' => 'Next Page',
            'pagination-showing' => 'Showing :firstItem to :lastItem of :total entries',
            'prev-page' => 'Previous Page',
        ],
    ],

    'errors' => [
        'go-to-home' => 'Go To Home',

        '404' => [
            'description' => 'Oops! The page you\'re looking for is on vacation. It seems we couldn\'t find what you were searching for.',
            'title' => '404 Page Not Found',
        ],

        '401' => [
            'description' => 'Oops! Looks like you\'re not allowed to access this page. It seems you\'re missing the necessary credentials.',
            'title' => '401 Unauthorized',
        ],

        '403' => [
            'description' => 'Oops! This page is off-limits. It appears you don\'t have the required permissions to view this content.',
            'title' => '403 Forbidden',
        ],

        '419' => [
            'description' => 'Your session expired for security. Go back, reload the page and try again.',
            'title' => '419 Page expired',
        ],

        '429' => [
            'description' => 'You made too many requests in a short time. Wait a minute and try again.',
            'title' => '429 Too many requests',
        ],

        '500' => [
            'description' => 'Oops! Something went wrong. It seems we\'re having trouble loading the page you\'re looking for.',
            'title' => '500 Internal Server Error',
        ],

        '503' => [
            'description' => 'Oops! Looks like we\'re temporarily down for maintenance. Please check back in a bit.',
            'title' => '503 Service Unavailable',
        ],
    ],

    'layouts' => [
        'address' => 'Address',
        'downloadable-products' => 'Downloadable Products',
        'gdpr-request' => 'GDPR Requests',
        'my-account' => 'My Account',
        'orders' => 'Orders',
        'profile' => 'Profile',
        'reviews' => 'Reviews',
        'wishlist' => 'Wishlist',
    ],

    'subscription' => [
        'already' => 'You are already subscribed to our newsletter.',
        'subscribe-success' => 'You have successfully subscribed to our newsletter.',
        'unsubscribe-success' => 'You have successfully unsubscribed to our newsletter.',
    ],

    'emails' => [
        'dear' => 'Dear :customer_name',
        'thanks' => 'If you need any kind of help please contact us at <a href=":link" style=":style">:email</a>.<br/>Thanks!',

        'layout' => [
            'hello'           => 'Hi :name,',
            'store'           => 'Visit the store',
            'account'         => 'My account',
            'contact'         => 'Contact',
            'button-fallback' => 'Button not working? Copy and paste this link into your browser:',
            'tracking'        => 'Tracking number',
            'kicker-order'    => 'Order #:id',
            'kicker-invoice'  => 'Invoice #:id',
            'kicker-account'  => 'Your account',
            'kicker-security' => 'Security',
            'kicker-news'     => 'Newsletter',
            'kicker-contact'  => 'Contact form',
            'kicker-privacy'  => 'Data privacy',
            'kicker-complaint' => 'Complaints book',
            'kicker-admin'    => 'Admin panel',
            'contact-name'    => 'Name',
            'contact-email'   => 'Email',
            'contact-phone'   => 'Phone',
            'contact-message' => 'Message',
            'view-order'       => 'View my order',
            'view-order-admin' => 'View order in the admin',
            'view-customer'    => 'View customer',
            'view-request'     => 'View request',
        ],

        'customers' => [
            'registration' => [
                'credentials-description' => 'Your account has been created. Your account details are below:',
                'description' => 'Your account has now been created successfully and you can login using your email address and password credentials. Upon logging in, you will be able to access other services including reviewing past orders, wishlists and editing your account information.',
                'greeting' => 'Welcome and thank you for registering with us!',
                'password' => 'Password',
                'sign-in' => 'Sign in',
                'subject' => 'New Customer Registration',
                'username-email' => 'Username/Email',
            ],

            'forgot-password' => [
                'description' => 'You are receiving this email because we received a password reset request for your account.',
                'greeting' => 'Forgot Password!',
                'reset-password' => 'Reset Password',
                'subject' => 'Reset Password Email',
            ],

            'update-password' => [
                'description' => 'You are receiving this email because you have updated your password.',
                'greeting' => 'Password Updated!',
                'subject' => 'Password Updated',
            ],

            'verification' => [
                'description' => 'Please click the button below to verify your email address.',
                'greeting' => 'Welcome!',
                'subject' => 'Account Verification Email',
                'verify-email' => 'Verify Email Address',
            ],

            'commented' => [
                'description' => 'Note Is - :note',
                'subject' => 'New comment Added',
            ],

            'subscribed' => [
                'description' => 'Congratulations and welcome to our newsletter community! We\'re excited to have you on board and keep you updated with the latest news, trends, and exclusive offers.',
                'greeting' => 'Welcome to our newsletter!',
                'subject' => 'You! Subscribe to Our Newsletter',
                'unsubscribe' => 'Unsubscribe',
            ],

            'gdpr' => [
                'new-delete-request' => 'New Request For Data Delete',
                'new-update-request' => 'New Request For Data Update',

                'new-request' => [
                    'delete-summary' => 'Summary of Delete Request',
                    'message' => 'Message : ',
                    'request-status' => 'Request Status : ',
                    'request-type' => 'Request Type : ',
                    'update-summary' => 'Summary of Update Request',
                ],

                'status-update' => [
                    'subject' => 'Your GDPR Request Has Been Updated',
                    'summary' => 'Your GDPR Request Status has been Updated',
                    'request-status' => 'Request Status:',
                    'request-type' => 'Request Type:',
                    'message' => 'Message:',
                ],
            ],

            'reminder' => [
                'already-paid' => 'If you have already made the payment, please disregard this message.',
                'invoice-overdue' => 'This is a gentle reminder that your invoice is now overdue. We kindly request you to make the payment at your earliest convenience.',
                'subject' => 'Invoice reminder',
            ],
        ],

        'contact-us' => [
            'contact-from' => 'via Website Contact Form',
            'reply-to-mail' => 'please reply to this email.',
            'reach-via-phone' => 'Alternatively, you can reach us by phone at',
            'inquiry-from' => 'Inquiry from',
            'to' => 'To contact',
        ],

        'complaint-book' => [
            'subject' => 'We have received your complaint No. :correlative',
            'greeting' => 'Hi :name,',
            'confirmation' => 'We have registered your complaint with number <strong>:correlative</strong> in our Complaints Book. Here is what you submitted:',
            'response-time' => 'We will respond within a maximum of 15 business days to this same email. Please keep your complaint number for any follow-up.',
            'resolved-subject' => 'Update on your complaint No. :correlative',
            'resolved-intro' => 'We\'d like to let you know that your complaint <strong>:correlative</strong> has been attended to.',
            'resolved-response' => 'Response',
            'resolved-footer' => 'If you have any further questions about this response, you can reply directly to this email.',
        ],

        'orders' => [
            'created' => [
                'greeting' => 'Thanks for your Order :order_id placed on :created_at',
                'subject' => 'New Order Confirmation',
                'summary' => 'Summary of Order',
                'title' => 'Order Confirmation!',
            ],

            'invoiced' => [
                'greeting' => 'Your invoice #:invoice_id for Order :order_id created on :created_at',
                'subject' => 'New Invoice Confirmation',
                'summary' => 'Summary of Invoice',
                'title' => 'Invoice Confirmation!',
            ],

            'shipped' => [
                'greeting' => 'Your order :order_id placed on :created_at has been shipped',
                'subject' => 'New Shipment Confirmation',
                'summary' => 'Summary of Shipment',
                'title' => 'Order Shipped!',
            ],

            'refunded' => [
                'greeting' => 'Refund has been initiated for the :order_id placed on :created_at',
                'subject' => 'New Refund Confirmation',
                'summary' => 'Summary of Refund',
                'title' => 'Order Refunded!',
            ],

            'canceled' => [
                'greeting' => 'Your Order :order_id placed on :created_at has been canceled',
                'subject' => 'New Order Canceled',
                'summary' => 'Summary of Order',
                'title' => 'Order Canceled!',
            ],

            'commented' => [
                'subject' => 'New comment Added',
                'title' => 'New comment added to your order :order_id placed on :created_at',
            ],

            'billing-address' => 'Billing Address',
            'carrier' => 'Carrier',
            'contact' => 'Contact',
            'discount' => 'Discount',
            'excl-tax' => 'Excl. Tax: ',
            'grand-total' => 'Grand Total',
            'name' => 'Name',
            'payment' => 'Payment',
            'price' => 'Price',
            'qty' => 'Qty',
            'shipping' => 'Shipping',
            'shipping-address' => 'Shipping Address',
            'shipping-handling' => 'Shipping Handling',
            'shipping-handling-excl-tax' => 'Shipping Handling (Excl. Tax)',
            'shipping-handling-incl-tax' => 'Shipping Handling (Incl. Tax)',
            'sku' => 'SKU',
            'subtotal' => 'Subtotal',
            'subtotal-excl-tax' => 'Subtotal (Excl. Tax)',
            'subtotal-incl-tax' => 'Subtotal (Incl. Tax)',
            'tax' => 'Tax',
            'tracking-number' => 'Tracking Number : :tracking_number',
        ],
    ],

    'ux' => [
        'offer' => [
            'coupon' => 'Coupon',
            'copy'   => 'Copy coupon',
            'copied' => 'Copied!',
        ],

        'tax-id' => [
            'label-pe'    => 'RUC, DNI or CE (optional)',
            'placeholder' => 'E.g. 20123456789 · 45678912 · 001234567',
            'ruc-company' => 'Valid RUC · company',
            'ruc-person'  => 'Valid RUC · person with business',
            'ruc-other'   => 'Valid RUC',
            'dni'         => 'Valid DNI',
            'ce'          => 'Foreigner ID card (CE)',
            'typing'      => 'DNI: 8 digits · RUC: 11 · CE: 9 to 12',
            'bad-ruc'     => 'Check the RUC: the check digit does not match',
            'bad'         => 'Check the document: RUC (11), DNI (8) or CE (9 to 12, no symbols)',
        ],

        'ubigeo' => [
            'department' => 'Department',
            'province'   => 'Province',
            'district'   => 'District',
            'label'      => 'Province and district',
        ],

        'combo' => [
            'search' => 'Type to search…',
            'empty'  => 'No results',
        ],

        'cms-flow' => [
            'label'       => 'Laravel development flow',
            'kicker'      => 'Pipeline · Metadatape',
            'live'        => 'Live',
            'source'      => 'Input',
            'command'     => 'laravel new your-project',
            'source-text' => 'Your idea enters the pipeline and goes through every stage.',
            'sink'        => 'Production',
            'builds'      => 'Builds',
            'checks'      => 'checks',
            'idle'        => 'Waiting',
            'running'     => 'Processing',
            'ok'          => 'OK',
        ],

        'flow' => [
            'title'   => 'How to buy',
            'label'   => 'Purchase flow: choose, pay and download',
            'step-1'  => ['title' => 'Pick your template', 'text' => 'Browse our categories'],
            'step-2'  => ['title' => 'Pay securely', 'text' => 'Yape, Visa, Mastercard or PayPal'],
            'step-3'  => ['title' => 'Download instantly', 'text' => 'From your account, anytime'],
            'file'    => 'template.zip',
            'downloading' => 'Downloading…',
            'ready'       => 'Done · saved to your account',
            'secure'  => 'Encrypted payment via Culqi and PayPal',
        ],
        'loading' => 'Loading products…',

        'auth' => [
            'kicker-login'  => 'Customers',
            'kicker-signup' => 'New account',
            'kicker-forgot' => 'Account recovery',
            'kicker-reset'  => 'New password',
        ],

        'hero' => [
            'kicker' => 'Metadatape Store · Templates + AI',
            'title' => 'Templates and software ready for production.',
            'text' => 'Admin, UI, SaaS and eCommerce on Laravel. Pay, download and ship today.',
            'cta-primary' => 'Browse templates',
            'cta-secondary' => 'See the Elephpant',
            'label' => 'Highlights',
            'go-to' => 'Go to slide :n',
            'pause' => 'Pause carousel',
            'play' => 'Play carousel',
        ],

        'empty' => [
            'cart-kicker' => 'Cart',
            'cart-kart'   => 'Waiting for your first template',
            'cart-text'   => 'Browse our Admin, UI, SaaS and eCommerce templates, or take home the handmade Elephpant.',
            'cart-cta'    => 'Browse products',
            'categories'  => 'Categories',
        ],

        'error' => [
            'kicker'     => 'Error :code',
            'search'     => 'Search a template…',
            'search-btn' => 'Search',
            'kart-404'   => 'Off the track',
            'kart-403'   => 'Track closed',
        ],

        'social-continue' => 'Continue with :provider',

        'contact' => [
            'kicker'          => 'Contact',
            'title'           => "Let's talk.",
            'email'           => 'Email',
            'response'        => 'Response time',
            'response-value'  => 'Under 24 business hours',
            'location'        => 'Location',
            'location-value'  => 'Lima, Peru · Serving all of Latin America',
            'faq'             => 'You may already have the answer',
            'faq-downloads'   => 'Where do I download my purchases?',
            'faq-payments'    => 'Payment methods',
            'faq-refunds'     => 'Refund policy',
            'faq-complaints'  => 'Complaints book',
            'form-title'      => 'Write to us',
            'form-lead'       => 'Tell us what you need: a pre-sale question, a download or a custom project.',
            'optional'        => '(optional)',
            'placeholder'     => 'Hi, I wanted to ask about…',
            'sending'         => 'Sending…',
            'privacy'         => 'We only use your details to reply to your message.',
            'sent-kicker'     => 'Message sent',
            'sent-title'      => 'Thanks for writing to us!',
            'back-home'       => 'Back to the store',
            'another'         => 'Send another message',
        ],

        'cookies' => [
            'kicker' => 'Privacy',
            'lead'   => 'Choose which cookies you accept. You can change it anytime.',
        ],

        'account' => [
            'title'             => 'My account',
            'menu'              => 'Account menu',
            'hello'             => 'Hi, :name',
            'greeting-morning'  => 'Good morning',
            'greeting-afternoon'=> 'Good afternoon',
            'greeting-evening'  => 'Good evening',
            'lead'              => 'Your orders, downloads and details in one place.',
            'explore'           => 'Browse templates',
            'stat-orders'       => 'Orders',
            'stat-downloads'    => 'Downloads ready',
            'stat-wishlist'     => 'In your wishlist',
            'stat-addresses'    => 'Addresses',
            'recent'            => 'Recent orders',
            'see-all'           => 'See all',
            'no-orders'         => 'No orders yet. Your first template is waiting.',
            'download'          => 'Download',
            'download-wait'     => 'Unlocks once payment is confirmed',
            'downloads-left'    => 'Downloads left',
            'downloads-empty'   => 'When you buy a template, it will show up here ready to download.',
            'empty-address-text'  => 'Save an address to make your next purchases faster.',
            'empty-wishlist-text' => 'Tap the heart on any template to save it here.',
            'empty-reviews-text'  => 'When you buy and review a template, your reviews will show up here.',
            'kicker'            => 'My account',
        ],

        'success' => [
            'kicker'              => 'Order confirmed',
            'title'               => 'Thanks for your purchase!',
            'lead'                => 'We sent the details to :email. Keep your order number in case you need help.',
            'steps'               => 'What happens next',
            'step-received'       => 'Order received',
            'step-received-text'  => 'It is already registered.',
            'step-payment'        => 'Payment',
            'step-payment-ok'     => 'Confirmed.',
            'step-payment-wait'   => 'We are verifying it.',
            'step-download'       => 'Download',
            'step-download-text'  => 'Available in your account once payment is confirmed.',
            'step-ready'          => 'Ready to download.',
            'step-delivery'       => 'Delivery',
            'step-delivery-text'  => 'We will email you.',
            'order'               => 'Order',
            'copy'                => 'Copy order number',
            'copied'              => 'Copied',
            'payment'             => 'Payment method',
            'email'               => 'Email',
            'total'               => 'Total',
            'go-downloads'        => 'Go to my downloads',
            'view-order'          => 'View my order',
        ],

        'search-empty' => [
            'kicker'       => 'No results',
            'title'        => 'We could not find any templates',
            'title-term'   => 'Nothing found for',
            'tip-spelling' => 'Check the spelling',
            'tip-general'  => 'Try more general words',
            'tip-filters'  => 'Remove a filter',
            'placeholder'  => 'Try: admin, dashboard, landing…',
            'again'        => 'Search',
            'browse'       => 'Or browse',
        ],

        'search-kicker' => 'Search',

        'category' => [
            'breadcrumb' => 'Breadcrumb',
            'home'       => 'Home',
        ],

        'product' => [
            'digital'  => 'Digital download',
            'includes' => 'Includes',
            'physical' => 'Handmade',
            'trust'    => [
                'download' => 'Instant download',
                'download-text' => 'Available in your account as soon as payment is confirmed.',
                'shipping' => 'Free shipping',
                'shipping-text' => 'Hand-knitted and shipped to your door.',
                'payment' => 'Secure payment',
                'payment-text' => 'Card, Yape or PayPal over an encrypted connection.',
                'support' => '24/7 support',
                'support-text' => 'We help you by chat and email.',
            ],
        ],

        'toast' => [
            'close'   => 'Dismiss notification',
            'error'   => 'Something went wrong',
            'info'    => 'Notice',
            'success' => 'Done',
            'warning' => 'Heads up',
        ],
    ],

];
