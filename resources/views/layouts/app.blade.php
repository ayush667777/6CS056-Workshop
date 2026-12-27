<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Training Institute</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.5; margin: 0; color: #222; }
        header, main { max-width: 960px; margin: 0 auto; padding: 1rem; }
        header { border-bottom: 1px solid #ddd; }
        nav a { margin-right: 1rem; }
        main { padding-top: 1.5rem; }
        table { border-collapse: collapse; width: 100%; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: .5rem; text-align: left; }
        label { display: block; font-weight: bold; margin-top: .75rem; }
        input, textarea, select { box-sizing: border-box; max-width: 100%; padding: .4rem; width: 24rem; }
        input[type="checkbox"] { width: auto; }
        textarea { min-height: 5rem; }
        button, .button { cursor: pointer; margin-top: .75rem; }
        .success { background: #e7f6e7; padding: .75rem; }
        .errors { background: #fdecec; padding: .75rem 2rem; }
        .actions form { display: inline; }
    </style>
</head>
<body>
    <header>
        <h1>Training Institute</h1>
        <nav aria-label="Main navigation">
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>
        </nav>
    </header>
    <main>
        @if (session('success'))
            <p class="success" role="status">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="errors" role="alert">
                <p>Please correct the following errors:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
