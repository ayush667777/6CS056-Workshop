<nav aria-label="Main navigation">
    <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
    <a href="{{ route('students.index') }}" @class(['active' => request()->routeIs('students.*')])>Students</a>
    <a href="{{ route('courses.index') }}" @class(['active' => request()->routeIs('courses.*')])>Courses</a>
</nav>
