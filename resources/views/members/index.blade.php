<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Members</title></head>
<body>
<table>
    <thead>
        <tr><th>Member</th><th>Tenant</th><th>Encounters</th><th>Last visit</th></tr>
    </thead>
    <tbody>
        @foreach ($members as $member)
            <tr>
                <td>{{ $member->full_name }}</td>
                <td>{{ $member->tenant->name }}</td>
                <td>{{ $member->encounters_count }}</td>
                <td>{{ \App\Services\DateHelper::formatDate($member->encounters_max_service_date) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
{{ $members->links() }}
</body>
</html>