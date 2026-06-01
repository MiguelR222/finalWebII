<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte administrativo</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #0f172a;
        }
        h1 {
            font-size: 18px;
            margin: 0 0 4px;
        }
        .meta {
            font-size: 10px;
            color: #475569;
            margin: 0 0 12px;
        }
        .summary table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .summary td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
        }
        .section {
            margin-top: 16px;
            page-break-inside: avoid;
        }
        .user-title {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .user-meta {
            font-size: 10px;
            color: #475569;
            margin-bottom: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #e2e8f0;
            padding: 4px 6px;
            vertical-align: top;
        }
        th {
            background: #f8fafc;
            font-size: 9px;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.4px;
        }
    </style>
</head>
<body>
    <h1>Reporte administrativo</h1>
    <p class="meta">Generado: {{ $generatedAt->format('d/m/Y H:i') }}</p>

    <div class="summary">
        <table>
            <tr>
                <td><strong>Total usuarios:</strong> {{ $stats['users'] }}</td>
                <td><strong>Total retos:</strong> {{ $stats['challenges'] }}</td>
                <td><strong>Activos:</strong> {{ $stats['active'] }}</td>
                <td><strong>Completados:</strong> {{ $stats['completed'] }}</td>
                <td><strong>Fallidos:</strong> {{ $stats['failed'] }}</td>
                <td><strong>Registros:</strong> {{ $stats['entries'] }}</td>
            </tr>
            <tr>
                <td><strong>Abandonados:</strong> {{ $stats['abandoned'] }}</td>
                <td colspan="5"><strong>Filtros:</strong> {{ trim($filters['q']) !== '' ? 'Busqueda activa' : 'Sin busqueda' }}</td>
            </tr>
        </table>
    </div>

    @foreach($users as $user)
        <div class="section">
            <div class="user-title">{{ $user->name }}</div>
            <div class="user-meta">
                {{ $user->email }} · Rol: {{ $user->role }} · Retos: {{ $user->challenges->count() }}
            </div>

            @if($user->challenges->isEmpty())
                <p class="meta">Sin retos registrados para este usuario.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Reto</th>
                            <th>Categoria</th>
                            <th>Dificultad</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                            <th>Racha</th>
                            <th>Progreso</th>
                            <th>Cumplimiento (%)</th>
                            <th>Estado</th>
                            <th>Entradas</th>
                            <th>Ultimo avance</th>
                            <th>Notas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->challenges as $challenge)
                            <tr>
                                <td>{{ $challenge->title }}</td>
                                <td>{{ $categories[$challenge->category] ?? $challenge->category }}</td>
                                <td>{{ $difficulties[$challenge->difficulty] ?? $challenge->difficulty }}</td>
                                <td>{{ $challenge->start_date?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $challenge->end_date?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $challenge->current_streak }}</td>
                                <td>{{ $challenge->progress_percentage }}%</td>
                                <td>{{ $challenge->progress_percentage }}%</td>
                                <td>{{ $challenge->status_label }}</td>
                                <td>{{ $challenge->progress_entries_count ?? 0 }}</td>
                                <td>{{ $challenge->last_progress_date ? $challenge->last_progress_date->format('d/m/Y') : 'Sin registros' }}</td>
                                <td>{{ $challenge->notes_entries_count ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endforeach
</body>
</html>
