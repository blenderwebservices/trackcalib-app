<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TrackCalib — ISO 17025 Tracking</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #a855f7;
            --background: #0f172a;
            --surface: rgba(30, 41, 59, 0.7);
            --text: #f8fafc;
            --text-muted: #94a3b8;
            --border: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top left, #1e1b4b, #0f172a);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .glass-card {
            background: var(--surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            border-bottom: 1px solid var(--border);
            background: rgba(15, 23, 42, 0.8);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: white;
        }

        .logo-box {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .nav-link {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: white;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .badge {
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-scheduled { background: rgba(71, 85, 105, 0.2); border: 1px solid #475569; color: #94a3b8; }
        .badge-in_progress { background: rgba(180, 83, 9, 0.2); border: 1px solid #b45309; color: #f59e0b; }
        .badge-completed { background: rgba(21, 128, 61, 0.2); border: 1px solid #15803d; color: #4ade80; }
        .badge-cancelled { background: rgba(185, 28, 28, 0.2); border: 1px solid #b91c1c; color: #f87171; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            text-align: left;
            padding: 15px 20px;
            color: var(--text-muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 20px;
            border-bottom: 1px solid var(--border);
        }

        tr:last-child td {
            border-bottom: none;
        }

        .btn-primary {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }

        .modal-content {
            max-width: 800px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
        }

        h1, h2, h3 {
            margin: 0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .info-label {
            color: var(--text-muted);
            font-size: 0.75rem;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
        }

        footer {
            text-align: center;
            padding: 40px;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <header>
        <a href="/" class="logo">
            <div class="logo-box">T</div>
            <h1 style="font-size: 1.4rem; letter-spacing: -1px;">TrackCalib</h1>
        </a>
        <nav style="display: flex; gap: 30px; align-items: center;">
            <a href="/" class="nav-link">Dashboard</a>
            @auth
                <a href="/admin" class="nav-link">Admin Panel</a>
            @else
                <a href="/admin/login" class="nav-link">Login</a>
            @endauth
        </nav>
    </header>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px;">
            <div>
                <h2 style="font-size: 2.2rem; margin-bottom: 5px;">Calibration Tracking</h2>
                <p style="color: var(--text-muted);">Real-time equipment monitoring & ISO 17025 validation.</p>
            </div>
            <div class="glass-card" style="padding: 15px 25px; display: flex; gap: 30px;">
                <div><span class="info-label">Active Jobs</span><div style="font-size: 1.4rem; font-weight: 700; color: #f59e0b;">{{ $jobs->where('status', 'in_progress')->count() }}</div></div>
                <div><span class="info-label">Today</span><div style="font-size: 1.4rem; font-weight: 700;">{{ $jobs->where('scheduled_at', '>=', now()->startOfDay())->count() }}</div></div>
            </div>
        </div>

        <div class="glass-card" style="padding: 0; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>Equipment</th>
                        <th>Technician</th>
                        <th>Status</th>
                        <th>Scheduled Date</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobs as $job)
                        <tr>
                            <td>
                                <div style="font-weight: 600; font-size: 1.05rem;">{{ $job->equipment->name }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">S/N: {{ $job->equipment->serial_number }}</div>
                            </td>
                            <td>
                                @if($job->technician)
                                    <div style="font-weight: 500;">{{ $job->technician->first_name }} {{ $job->technician->last_name }}</div>
                                @else
                                    <span style="color: var(--text-muted); font-style: italic;">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $job->status }}">{{ str_replace('_', ' ', $job->status) }}</span>
                            </td>
                            <td style="color: var(--text-muted); font-size: 0.95rem;">
                                {{ $job->scheduled_at ? $job->scheduled_at->format('M d, Y') : '---' }}
                            </td>
                            <td style="text-align: right;">
                                <a href="/?job={{ $job->id }}" class="btn-primary" style="padding: 8px 16px; font-size: 0.85rem;">View Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 60px; color: var(--text-muted);">
                                No calibration jobs found in the system.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($selectedJob)
        <div class="modal" id="jobModal">
            <div class="modal-content glass-card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px;">
                    <div>
                        <div style="color: var(--primary); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; margin-bottom: 5px;">Reference #CAL-{{ str_pad($selectedJob->id, 5, '0', STR_PAD_LEFT) }}</div>
                        <h2 style="font-size: 2rem;">Calibration Details</h2>
                    </div>
                    <a href="/" style="text-decoration: none; font-size: 1.5rem; color: var(--text-muted);">&times;</a>
                </div>

                <div class="info-grid" style="margin-bottom: 40px;">
                    <div class="glass-card" style="padding: 20px; background: rgba(0,0,0,0.1);">
                        <div class="info-label">Equipment</div>
                        <div class="info-value">{{ $selectedJob->equipment->name }}</div>
                        <div style="color: var(--text-muted); font-size: 0.85rem; margin-top: 5px;">
                            Model: {{ $selectedJob->equipment->model ?? 'N/A' }}<br>
                            S/N: {{ $selectedJob->equipment->serial_number }}<br>
                            Location: {{ $selectedJob->equipment->location ?? 'Global' }}
                        </div>
                    </div>
                    <div class="glass-card" style="padding: 20px; background: rgba(0,0,0,0.1);">
                        <div class="info-label">Verification</div>
                        <div class="info-value">
                            <span class="badge badge-{{ $selectedJob->status }}">{{ str_replace('_', ' ', $selectedJob->status) }}</span>
                        </div>
                        <div style="color: var(--text-muted); font-size: 0.85rem; margin-top: 15px;">
                            Technician: {{ $selectedJob->technician ? $selectedJob->technician->first_name . ' ' . $selectedJob->technician->last_name : 'Pending' }}<br>
                            Scheduled: {{ $selectedJob->scheduled_at ? $selectedJob->scheduled_at->format('M d, Y') : 'N/A' }}<br>
                            Completed: {{ $selectedJob->completed_at ? $selectedJob->completed_at->format('M d, Y') : '---' }}
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 40px;">
                    <div class="info-label">Notes & Observations</div>
                    <div style="background: rgba(0,0,0,0.2); padding: 20px; border-radius: 12px; font-size: 0.95rem; line-height: 1.6; border: 1px solid var(--border);">
                        {{ $selectedJob->notes ?: 'No additional notes provided for this calibration job.' }}
                    </div>
                </div>

                <div style="display: flex; gap: 20px;">
                    @if($selectedJob->certificate_path)
                        <a href="{{ Storage::url($selectedJob->certificate_path) }}" target="_blank" class="btn-primary" style="flex: 1; text-align: center;">
                            Download ISO 17025 Certificate
                        </a>
                    @endif
                    <a href="/" class="btn-primary" style="background: transparent; border: 1px solid var(--border); flex: 1; text-align: center;">
                        Close
                    </a>
                </div>
            </div>
        </div>
    @endif

    <footer>
        &copy; 2025 TrackCalib. Specialized Detection Systems. All rights reserved.
    </footer>
</body>
</html>
