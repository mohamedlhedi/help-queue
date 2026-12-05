<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Help Queue')</title>
<style>
body { font-family: system-ui, sans-serif; max-width: 760px; margin: 40px auto;
padding: 0 16px; color: #1f2933; }
header { display: flex; justify-content: space-between; align-items: center;
border-bottom: 1px solid #ddd; padding-bottom: 12px; margin-bottom: 24px; }
header a { text-decoration: none; color: inherit; font-weight: 700; }
.ticket { border: 1px solid #ddd; border-radius: 8px; padding: 12px 16px;
margin-bottom: 12px; }
.topic { background: #eef2ff; border-radius: 99px; padding: 2px 10px; font-size: 14px; margin-left: 8px; }
.flash { background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 10px 14px; }
.error { color: #b91c1c; }
.topic-filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
.topic-filters a { text-decoration: none; background: #f1f5f9; border-radius: 99px; padding: 4px 14px; font-size: 14px; color: #1f2933; }
.topic-filters a.active-topic { background: #4f46e5; color: #fff; }
</style>
</head>
<body>
<header>
    <a href="{{ route('tickets.index') }}">Help Queue</a>
    <a href="{{ route('tickets.create') }}">+ Ask for help</a>
</header>
@if (session('message'))
    <p class="flash">{{ session('message') }}</p>
@endif
<main>
@yield('content')
</main>
</body>
</html>
