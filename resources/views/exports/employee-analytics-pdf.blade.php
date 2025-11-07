<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Performance Analytics - {{ $employee['name'] }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #f97316;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #f97316;
            margin: 0;
        }
        .employee-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .summary-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #f97316;
        }
        .stat-label {
            font-size: 14px;
            color: #6b7280;
            margin-top: 5px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background: #f9fafb;
            font-weight: bold;
        }
        .insights {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        .insight-item {
            margin-bottom: 10px;
            padding: 8px;
            border-left: 4px solid #3b82f6;
            background: #fff;
        }
        .trend-indicator {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .trend-improving { background: #dcfce7; color: #166534; }
        .trend-declining { background: #fef2f2; color: #991b1b; }
        .trend-stable { background: #f0f9ff; color: #1e40af; }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Employee Performance Analytics Report</h1>
        <p>Generated on {{ $export_date }}</p>
    </div>

    <div class="employee-info">
        <h2>Employee Information</h2>
        <p><strong>Name:</strong> {{ $employee['name'] }}</p>
        <p><strong>Email:</strong> {{ $employee['email'] }}</p>
        <p><strong>Department:</strong> {{ $employee['department'] ?? 'Not specified' }}</p>
        <p><strong>Role:</strong> {{ ucfirst($employee['role']) }}</p>
        <p><strong>Quarters Analyzed:</strong> {{ implode(', ', $quarters_analyzed) }}</p>
    </div>

    <div class="section">
        <h2>Performance Summary</h2>
        <div class="summary-stats">
            <div class="stat-card">
                <div class="stat-value">{{ $summary_stats['overall_score'] ?? 'N/A' }}/5.0</div>
                <div class="stat-label">Average Appraisal Score</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $summary_stats['okr_achievement'] ?? 'N/A' }}%</div>
                <div class="stat-label">Average OKR Achievement</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $summary_stats['development_needs'] ?? 'N/A' }}</div>
                <div class="stat-label">Total Development Needs</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $summary_stats['quarters_analyzed'] ?? 'N/A' }}</div>
                <div class="stat-label">Quarters Analyzed</div>
            </div>
        </div>
    </div>

    @if(!empty($trend_indicators))
    <div class="section">
        <h2>Performance Trends</h2>
        @if(isset($trend_indicators['appraisal_trend']))
            <p>
                <strong>Appraisal Trend:</strong> 
                <span class="trend-indicator trend-{{ $trend_indicators['appraisal_trend']['direction'] === 'improving' ? 'improving' : ($trend_indicators['appraisal_trend']['direction'] === 'declining' ? 'declining' : 'stable') }}">
                    {{ ucfirst($trend_indicators['appraisal_trend']['direction']) }}
                    @if($trend_indicators['appraisal_trend']['change'] != 0)
                        ({{ $trend_indicators['appraisal_trend']['change'] > 0 ? '+' : '' }}{{ number_format($trend_indicators['appraisal_trend']['change'], 2) }})
                    @endif
                </span>
            </p>
        @endif
        
        @if(isset($trend_indicators['okr_trend']))
            <p>
                <strong>OKR Trend:</strong> 
                <span class="trend-indicator trend-{{ $trend_indicators['okr_trend']['direction'] === 'improving' ? 'improving' : ($trend_indicators['okr_trend']['direction'] === 'declining' ? 'declining' : 'stable') }}">
                    {{ ucfirst($trend_indicators['okr_trend']['direction']) }}
                    @if($trend_indicators['okr_trend']['change'] != 0)
                        ({{ $trend_indicators['okr_trend']['change'] > 0 ? '+' : '' }}{{ number_format($trend_indicators['okr_trend']['change'], 1) }}%)
                    @endif
                </span>
            </p>
        @endif
    </div>
    @endif

    <div class="section">
        <h2>Quarterly Performance Data</h2>
        <table>
            <thead>
                <tr>
                    <th>Quarter</th>
                    <th>Appraisal Score</th>
                    <th>OKR Achievement</th>
                    <th>KPI Average</th>
                    <th>Competency Average</th>
                    <th>Development Needs</th>
                    <th>Training Completed</th>
                </tr>
            </thead>
            <tbody>
                @foreach($performance_data as $quarter)
                <tr>
                    <td>{{ $quarter['quarter'] }}</td>
                    <td>{{ $quarter['appraisal_score'] ? number_format($quarter['appraisal_score'], 1) . '/5.0' : 'N/A' }}</td>
                    <td>{{ $quarter['okr_achievement_rate'] ? number_format($quarter['okr_achievement_rate'], 1) . '%' : 'N/A' }}</td>
                    <td>{{ $quarter['kpi_average'] ? number_format($quarter['kpi_average'], 1) . '/5.0' : 'N/A' }}</td>
                    <td>{{ $quarter['competency_average'] ? number_format($quarter['competency_average'], 1) . '/5.0' : 'N/A' }}</td>
                    <td>{{ $quarter['development_needs_count'] ?? 0 }}</td>
                    <td>{{ $quarter['training_completed'] ?? 0 }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(!empty($performance_insights))
    <div class="section">
        <h2>Performance Insights & Recommendations</h2>
        <div class="insights">
            @foreach($performance_insights as $insight)
            <div class="insight-item">
                <strong>{{ ucfirst(str_replace('_', ' ', $insight['type'])) }} ({{ ucfirst($insight['priority']) }} Priority):</strong>
                <p>{{ $insight['message'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if(!empty($correlation_analysis))
    <div class="section">
        <h2>Performance Correlation Analysis</h2>
        <p><strong>Correlation Coefficient:</strong> {{ $correlation_analysis['correlation_coefficient'] !== null ? number_format($correlation_analysis['correlation_coefficient'], 2) : 'N/A' }}</p>
        <p><strong>Alignment Strength:</strong> {{ ucfirst($correlation_analysis['correlation_strength'] ?? 'Unknown') }}</p>
        
        @if(!empty($correlation_analysis['performance_gaps']))
        <h3>Performance Gaps Identified:</h3>
        <ul>
            @foreach($correlation_analysis['performance_gaps'] as $gap)
            <li>
                <strong>{{ $gap['quarter'] }}:</strong> 
                {{ $gap['gap'] }}% gap 
                ({{ $gap['type'] === 'appraisal_higher' ? 'Appraisal higher than OKR' : 'OKR higher than Appraisal' }})
            </li>
            @endforeach
        </ul>
        @endif
    </div>
    @endif

    @if(!empty($development_data['recurring_themes']))
    <div class="section">
        <h2>Development Focus Areas</h2>
        <p><strong>Recurring Development Themes:</strong></p>
        <ul>
            @foreach($development_data['recurring_themes'] as $theme)
            <li>{{ $theme }}</li>
            @endforeach
        </ul>
        <p><em>These skill areas appear across multiple quarters, indicating consistent development focus areas.</em></p>
    </div>
    @endif

    <div class="footer">
        <p>This report was generated automatically by the Employee Performance Analytics system.</p>
        <p>For questions or support, please contact your HR department.</p>
    </div>
</body>
</html>