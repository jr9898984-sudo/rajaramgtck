<h2>Attendance Upload Summary</h2>

<p><strong>Branch ID:</strong> {{ $branchId }}</p>
<p><strong>Period:</strong> {{ $startDate }} to {{ $endDate }}</p>

<p>
    ✅ <strong>Records Inserted:</strong> {{ $inserted }}<br>
    🔁 <strong>Records Updated:</strong> {{ $updated }}
</p>

<p>📄 <strong>PDF Generated:</strong> <a href="{{ url($pdfUrl) }}">{{ $pdfUrl }}</a></p>
