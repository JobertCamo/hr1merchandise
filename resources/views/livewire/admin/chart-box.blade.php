<?php

use App\Models\Evaluation;
use App\Models\Application;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\DB;

new class extends Component {
    public function with() {

        // ✅ Applicant chart (works for SQLite)
        $applicantData = Application::select(
                DB::raw("strftime('%m', created_at) as month"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // ✅ Generate month labels (Jan, Feb, Mar...)
        $applicantLabels = array_map(function ($m) {
            return date("M", mktime(0, 0, 0, $m, 1));
        }, array_keys($applicantData));


        // ✅ Evaluation chart (Excellent / Good / Need Improvement)
        $evaluationData = Evaluation::selectRaw("
                strftime('%m', created_at) as month,
                SUM(CASE WHEN rating = 'Excellent' THEN 1 ELSE 0 END) as excellent_count,
                SUM(CASE WHEN rating = 'Good' THEN 1 ELSE 0 END) as good_count,
                SUM(CASE WHEN rating = 'Need Improvement' THEN 1 ELSE 0 END) as need_improvement_count
            ")
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                // Convert numeric month to short month name (e.g., 'Jan')
                $item->month = date('M', mktime(0, 0, 0, (int) $item->month, 1));
                return $item;
            });

        return [
            'applicantData' => $applicantData,
            'applicantLabels' => $applicantLabels,
            'evaluationData' => $evaluationData,
        ];
    }
};
?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Applicant Chart -->
    <div class="bg-white shadow rounded-lg p-5">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Monthly Applicant Engagement</h2>
        <div class="relative w-full h-64">
            <canvas id="trainingChart" class="w-full h-full"></canvas>
        </div>
    </div>

    <!-- Performance Chart -->
    <div class="bg-white shadow rounded-lg p-5">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Monthly New Hire Performance</h2>
        <div class="relative w-full h-64">
            <canvas id="performanceChart" class="w-full h-full"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // ✅ Applicant Chart Data
    const applicantData = @json(array_values($applicantData));
    const applicantLabels = @json($applicantLabels);

    // ✅ Draw Applicant Chart (Line)
    new Chart(document.getElementById("trainingChart"), {
        type: "pie",
        data: {
            labels: applicantLabels,
            datasets: [{
                label: "Applicants",
                data: applicantData,
                // backgroundColor: "rgba(59, 130, 246, 0.2)",
                // borderColor: "rgba(59, 130, 246, 1)",
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });

    // ✅ Evaluation Chart Data
    const chartData = @json($evaluationData);
    const labels = chartData.map(item => item.month);
    const excellent = chartData.map(item => item.excellent_count);
    const good = chartData.map(item => item.good_count);
    const needImprovement = chartData.map(item => item.need_improvement_count);

    // ✅ Draw Evaluation Chart (Bar)
    new Chart(document.getElementById('performanceChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Excellent',
                    data: excellent,
                    backgroundColor: 'rgba(34, 197, 94, 0.7)', // green
                },
                {
                    label: 'Good',
                    data: good,
                    backgroundColor: 'rgba(59, 130, 246, 0.7)', // blue
                },
                {
                    label: 'Need Improvement',
                    data: needImprovement,
                    backgroundColor: 'rgba(239, 68, 68, 0.7)', // red
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>
