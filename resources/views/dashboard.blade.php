<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --green-500: #22c55e;
            --green-600: #16a34a;
            --green-700: #15803d;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 40%, #6ee7b7 100%);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 30px 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.45;
            pointer-events: none;
        }
        body::before {
            width: 380px; height: 380px;
            background: radial-gradient(circle, #86efac, #4ade80);
            top: -80px; left: -80px;
        }
        body::after {
            width: 300px; height: 300px;
            background: radial-gradient(circle, #bbf7d0, #34d399);
            bottom: -60px; right: -60px;
        }

        .glass {
            width: 100%;
            max-width: 480px;
            background: rgba(255, 255, 255, 0.30);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 20px;
            padding: 24px;
            box-shadow:
                0 8px 32px rgba(16, 185, 89, 0.15),
                0 2px 8px rgba(0,0,0,0.06),
                inset 0 1px 0 rgba(255,255,255,0.7);
            position: relative;
            z-index: 1;
            animation: slideUp .5s cubic-bezier(.22,1,.36,1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--green-500), var(--green-700));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 3px 10px rgba(22,163,74,.3);
            flex-shrink: 0;
        }
        .avatar i { color: #fff; font-size: 1rem; }
        .user-name {
            font-size: .95rem;
            font-weight: 600;
            color: var(--green-700);
            margin: 0;
        }
        .user-subtitle {
            font-size: .75rem;
            color: #4b7a5a;
            margin: 0;
        }
        .btn-logout {
            background: rgba(255,255,255,0.45);
            border: 1.5px solid rgba(255,255,255,0.6);
            border-radius: 8px;
            color: var(--green-700);
            font-family: 'DM Sans', sans-serif;
            font-size: .8rem;
            font-weight: 600;
            padding: 6px 12px;
            cursor: pointer;
            display: flex; align-items: center; gap: 5px;
            transition: background .2s, box-shadow .2s;
        }
        .btn-logout:hover {
            background: rgba(255,255,255,0.65);
            box-shadow: 0 2px 8px rgba(22,163,74,.2);
        }

        /* Divider */
        .divider {
            height: 1px;
            background: rgba(255,255,255,0.55);
            margin-bottom: 20px;
        }

        /* Add note form */
        .add-note-card {
            background: rgba(255,255,255,0.25);
            border: 1px solid rgba(255,255,255,0.55);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 20px;
        }
        .section-label {
            font-size: .8rem;
            font-weight: 600;
            color: var(--green-700);
            margin-bottom: 10px;
            display: flex; align-items: center; gap: 6px;
        }
        .add-note-card input,
        .add-note-card textarea {
            font-family: 'DM Sans', sans-serif;
            font-size: .9rem;
            border-radius: 10px;
            border: 1.5px solid rgba(255,255,255,0.6);
            background: rgba(255,255,255,0.45);
            color: #1a3a25;
            padding: 10px 12px;
            width: 100%;
            transition: border-color .2s, background .2s, box-shadow .2s;
            resize: none;
            margin-bottom: 10px;
        }
        .add-note-card input::placeholder,
        .add-note-card textarea::placeholder { color: #6b9e7a; }
        .add-note-card input:focus,
        .add-note-card textarea:focus {
            outline: none;
            border-color: var(--green-500);
            background: rgba(255,255,255,0.65);
            box-shadow: 0 0 0 3px rgba(74,222,128,.22);
        }
        .btn-add {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: .92rem;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, var(--green-500), var(--green-700));
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(22,163,74,.3);
            transition: transform .15s, box-shadow .15s;
            display: flex; align-items: center; justify-content: center; gap: 7px;
        }
        .btn-add:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(22,163,74,.4);
        }
        .btn-add:active { transform: translateY(0); }

        /* Notes list */
        .notes-label {
            font-size: .8rem;
            font-weight: 600;
            color: var(--green-700);
            margin-bottom: 10px;
            display: flex; align-items: center; gap: 6px;
        }
        .note-card {
            background: rgba(255,255,255,0.35);
            border: 1px solid rgba(255,255,255,0.55);
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            transition: box-shadow .2s;
        }
        .note-card:hover {
            box-shadow: 0 4px 16px rgba(22,163,74,.15);
        }
        .note-title {
            font-size: .92rem;
            font-weight: 600;
            color: #1a3a25;
            margin-bottom: 4px;
            display: flex; align-items: center; gap: 6px;
        }
        .note-title i { color: var(--green-600); font-size: .85rem; }
        .note-content {
            font-size: .82rem;
            color: #3d6b4f;
            line-height: 1.5;
            margin-bottom: 10px;
        }
        .btn-delete {
            width: 100%;
            padding: 7px;
            border: 1.5px solid rgba(220,38,38,0.3);
            border-radius: 8px;
            background: rgba(254,226,226,0.4);
            color: #dc2626;
            font-family: 'DM Sans', sans-serif;
            font-size: .8rem;
            font-weight: 600;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 5px;
            transition: background .2s, border-color .2s;
        }
        .btn-delete:hover {
            background: rgba(254,226,226,0.7);
            border-color: rgba(220,38,38,0.5);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 30px 0 10px;
            color: #4b7a5a;
        }
        .empty-state i {
            font-size: 2.5rem;
            color: var(--green-500);
            opacity: .6;
            display: block;
            margin-bottom: 10px;
        }
        .empty-state p {
            font-size: .88rem;
            margin: 0;
        }
    </style>
</head>
<body>

<div class="glass">

    {{-- Header --}}
    <div class="dashboard-header">
        <div class="user-info">
            <div class="avatar"><i class="bi bi-person-fill"></i></div>
            <div>
                <p class="user-name">Hello, {{ auth()->user()->name }}</p>
                <p class="user-subtitle">My Notes</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

    <div class="divider"></div>

    {{-- Add Note Form --}}
    <div class="add-note-card">
        <div class="section-label">
            <i class="bi bi-plus-circle-fill"></i> New Note
        </div>
        <form method="POST" action="/notes">
            @csrf
            <input type="text" name="title" placeholder="Title" required>
            <textarea name="content" rows="3" placeholder="Write your note here..." required></textarea>
            <button type="submit" class="btn-add">
                <i class="bi bi-check2-circle"></i> Add Note
            </button>
        </form>
    </div>

    {{-- Notes List --}}
    @if(isset($notes) && count($notes) > 0)
        <div class="notes-label">
            <i class="bi bi-sticky-fill"></i> Your Notes ({{ count($notes) }})
        </div>
        @foreach($notes as $note)
            <div class="note-card">
                <div class="note-title">
                    <i class="bi bi-bookmark-fill"></i>
                    {{ $note->title }}
                </div>
                <div class="note-content">{{ $note->content }}</div>
                <form method="POST" action="/notes/{{ $note->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">
                        <i class="bi bi-trash3"></i> Delete
                    </button>
                </form>
            </div>
        @endforeach
    @else
        <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <p>No notes yet. Add your first one above!</p>
        </div>
    @endif

</div>

</body>
</html>