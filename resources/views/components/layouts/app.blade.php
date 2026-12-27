@props(['title' => 'Training Institute'])

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Training Institute</title>
    <style>
        body { color: #222; font-family: Arial, sans-serif; line-height: 1.5; margin: 0; }
        .site-header, main, .site-footer { margin: 0 auto; max-width: 960px; padding: 1rem; }
        .site-header { border-bottom: 1px solid #ddd; }
        .site-header h1 { margin: 0 0 .5rem; }
        nav a { margin-right: 1rem; }
        nav .active { font-weight: bold; }
        main { min-height: 65vh; padding-top: 1.5rem; }
        table { border-collapse: collapse; margin-top: 1rem; width: 100%; }
        th, td { border: 1px solid #ccc; padding: .5rem; text-align: left; }
        label { display: block; font-weight: bold; margin-top: .75rem; }
        .form-control { box-sizing: border-box; max-width: 100%; padding: .4rem; width: 24rem; }
        input[type="checkbox"] { width: auto; }
        textarea.form-control { min-height: 5rem; }
        button, .button { cursor: pointer; margin-top: .75rem; }
        .alert { margin: 1rem 0; padding: .75rem; }
        .alert-success { background: #e7f6e7; }
        .validation-errors { background: #fdecec; padding: .75rem 2rem; }
        .field-error { color: #a00; margin: .25rem 0; }
        .inline-form { display: inline; }
        .site-footer { border-top: 1px solid #ddd; }
    </style>
</head>
<body>
    <header class="site-header">
        <h1>Training Institute</h1>
        <x-navbar />
    </header>

    <main>
        <x-alert />

        @if ($errors->any())
            <div class="validation-errors" role="alert">
                <p>Please correct the following errors:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
