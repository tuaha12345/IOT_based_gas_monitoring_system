<?php require_once __DIR__ . '/auth.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gas Monitoring System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-bg: #f8f9fa;
            --dark-bg: #2c3e50;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
            transition: var(--transition);
        }
        
        body.dark-mode {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #f8f9fa;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            margin-bottom: 25px;
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: var(--transition);
        }
        
        body.dark-mode .header {
            background: var(--dark-bg);
            color: #f8f9fa;
        }
        
        .header h1 {
            color: #333;
            margin-bottom: 5px;
            font-size: 28px;
            transition: var(--transition);
        }
        
        body.dark-mode .header h1 {
            color: #f8f9fa;
        }
        
        .header p {
            color: #666;
            transition: var(--transition);
        }
        
        body.dark-mode .header p {
            color: #ddd;
        }
        
        .header-controls {
            display: flex;
            gap: 15px;
        }
        
        .logout-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            width: auto;
            cursor: pointer;
            padding: 10px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .theme-toggle {
            background: var(--primary-color);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        
        .theme-toggle:hover {
            background: var(--secondary-color);
            transform: rotate(180deg);
        }
        
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        body.dark-mode .card {
            background: var(--dark-bg);
            color: #f8f9fa;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .card h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 20px;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
        }
        
        body.dark-mode .card h2 {
            color: #f8f9fa;
            border-bottom-color: var(--primary-color);
        }
        
        .status-indicator {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-weight: bold;
            transition: var(--transition);
        }
        
        .status-normal {
            background: rgba(46, 204, 113, 0.2);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }
        
        .status-warning {
            background: rgba(243, 156, 18, 0.2);
            color: var(--warning-color);
            border-left: 4px solid var(--warning-color);
        }
        
        .status-critical {
            background: rgba(231, 76, 60, 0.2);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }
        
        .gas-value {
            font-size: 48px;
            font-weight: bold;
            text-align: center;
            padding: 20px;
            color: var(--primary-color);
            position: relative;
            transition: var(--transition);
        }
        
        .gas-value::after {
            content: "PPM";
            position: absolute;
            bottom: 5px;
            right: 20px;
            font-size: 16px;
            opacity: 0.7;
        }
        
        .gas-level-bar {
            height: 10px;
            background: #e0e0e0;
            border-radius: 5px;
            margin: 15px 0;
            overflow: hidden;
        }
        
        .gas-level-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--success-color), var(--warning-color), var(--danger-color));
            border-radius: 5px;
            transition: width 1s ease;
        }
        
        .control-section {
            margin-top: 20px;
        }
        
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }
        
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 34px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: var(--success-color);
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        
        .control-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            background: var(--light-bg);
            border-radius: 10px;
            margin-bottom: 10px;
            transition: var(--transition);
        }
        
        body.dark-mode .control-item {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .control-item:hover {
            background: rgba(102, 126, 234, 0.1);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .stat-item {
            padding: 15px;
            background: var(--light-bg);
            border-radius: 10px;
            text-align: center;
            transition: var(--transition);
        }
        
        body.dark-mode .stat-item {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        body.dark-mode .stat-label {
            color: #ddd;
        }
        
        .refresh-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .refresh-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .readings-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .readings-table th,
        .readings-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        body.dark-mode .readings-table th,
        body.dark-mode .readings-table td {
            border-bottom-color: rgba(255, 255, 255, 0.1);
        }
        
        .readings-table th {
            background: var(--primary-color);
            color: white;
            font-weight: 600;
        }
        
        .readings-table tr:hover {
            background: var(--light-bg);
        }
        
        body.dark-mode .readings-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        
        .alert-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .alert-yes {
            background: rgba(231, 76, 60, 0.2);
            color: var(--danger-color);
        }
        
        .alert-no {
            background: rgba(46, 204, 113, 0.2);
            color: var(--success-color);
        }
        
        .timestamp {
            color: #666;
            font-size: 14px;
        }
        
        body.dark-mode .timestamp {
            color: #bbb;
        }
        
        .delete-btn {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .delete-btn:hover {
            background: #c0392b;
            transform: scale(1.05);
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 20px;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            z-index: 1000;
            transform: translateX(150%);
            transition: transform 0.3s ease;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.success {
            background: var(--success-color);
        }
        
        .notification.error {
            background: var(--danger-color);
        }
        
        .notification.warning {
            background: var(--warning-color);
        }
        
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
            }
        }
        
        .chart-card {
            grid-column: span 2;
        }
        
        @media (max-width: 768px) {
            .chart-card {
                grid-column: span 1;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>🔥 Gas Leakage Detection & Monitoring System</h1>
                <p>Real-time monitoring and control dashboard</p>
            </div>
            <div class="header-controls">
                <button class="logout-btn" id="logoutBtn" title="Logout">
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt" style="color:#c0392b"> Logout</i>
                    </a>
                    
                </button>
                <button class="theme-toggle" id="themeToggle" title="Toggle Dark Mode">
                    <i class="fas fa-moon"></i>
                </button>

            </div>
        </div>
        
        <div class="dashboard">
            <!-- Current Status Card -->
            <div class="card">
                <h2><i class="fas fa-tachometer-alt"></i> Current Gas Level</h2>
                <div class="gas-value" id="currentGasValue">---</div>
                <div class="gas-level-bar">
                    <div class="gas-level-fill" id="gasLevelBar" style="width: 0%"></div>
                </div>
                <div class="status-indicator" id="statusIndicator">
                    <span>Status: Loading...</span>
                </div>
                <div class="timestamp" id="lastUpdate">Last update: ---</div>
            </div>
            
            <!-- Control Card -->
            <div class="card">
                <h2><i class="fas fa-sliders-h"></i> Gas Control</h2>
                <div class="control-section">
                    <div class="control-item">
                        <span><strong>Gas Flow</strong></span>
                        <label class="switch">
                            <input type="checkbox" id="gasFlowSwitch" onchange="toggleGasFlow()">
                            <span class="slider"></span>
                        </label>
                    </div>
                    <!-- <div class="control-item">
                        <span><strong>Auto Mode</strong></span>
                        <label class="switch">
                            <input type="checkbox" id="autoModeSwitch" onchange="toggleAutoMode()">
                            <span class="slider"></span>
                        </label>
                    </div> -->
                    <p style="margin-top: 10px; color: #666; font-size: 14px;">
                        Toggle to control the gas solenoid valve (ON/OFF)
                    </p>
                </div>
            </div>
            
            <!-- Statistics Card -->
            <div class="card">
                <h2><i class="fas fa-chart-pie"></i> Statistics</h2>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-value" id="totalReadings">0</div>
                        <div class="stat-label">Latest Readings</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" id="totalAlerts">0</div>
                        <div class="stat-label">Total Alerts</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" id="avgValue">0</div>
                        <div class="stat-label">Average Value</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" id="maxValue">0</div>
                        <div class="stat-label">Max Value</div>
                    </div>
                </div>
                <div style="margin-top: 15px;">
                    <button class="refresh-btn" onclick="loadAllData()">
                        <i class="fas fa-sync-alt"></i> Refresh Data
                    </button>
                </div>
            </div>
            
            <!-- Chart Card -->
            <div class="card chart-card">
                <h2><i class="fas fa-chart-line"></i> Gas Level History</h2>
                <div class="chart-container">
                    <canvas id="gasChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Recent Readings Table -->
        <div class="card">
            <h2><i class="fas fa-table"></i> Recent 20 Readings</h2>
            <table class="readings-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gas Value</th>
                        <th>Alert</th>
                        <th>Date & Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="readingsTableBody">
                    <tr>
                        <td colspan="5" style="text-align: center;">
                            <div class="loading-spinner"></div> Loading...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="notification" id="notification"></div>
    
    <script>
        const userId = 1; // Change this to your user ID
        const apiUrl = 'gas_api.php';
        let gasChart = null;
        let autoMode = false;
        
        // Initialize chart
        function initChart() {
            const ctx = document.getElementById('gasChart').getContext('2d');
            gasChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Gas Level (PPM)',
                        data: [],
                        backgroundColor: 'rgba(102, 126, 234, 0.2)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Gas Level (PPM)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Time'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    }
                }
            });
        }
        
        // Update chart with new data
        function updateChart(data) {
            if (!gasChart) return;
            
            const labels = data.map(item => {
                const date = new Date(item.reading_time);
                return date.toLocaleTimeString();
            });
            
            const values = data.map(item => item.gas_value);
            
            gasChart.data.labels = labels;
            gasChart.data.datasets[0].data = values;
            gasChart.update();
        }
        
        // Show notification
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type}`;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }
        
        // Toggle dark mode
        document.getElementById('themeToggle').addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');
            const icon = this.querySelector('i');
            if (document.body.classList.contains('dark-mode')) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            }
        });
        
        // Load data on page load
        window.onload = function() {
            
            initChart();
            loadAllData();
            // Auto-refresh every 5 seconds
            setInterval(loadAllData, 5000);
        };
        
        function loadAllData() {
            loadLatestReading();
            loadReadings();
            loadGasControl();
        }
        
        function loadLatestReading() {
            fetch(`${apiUrl}?action=get_latest&user_id=${userId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data) {
                        const gasValue = data.data.gas_value;
                        const alert = data.data.alert;
                        const time = data.data.reading_time;
                        
                        document.getElementById('currentGasValue').textContent = gasValue;
                        document.getElementById('lastUpdate').textContent = `Last update: ${time}`;
                        
                        // Update gas level bar
                        const percentage = Math.min(gasValue / 10, 100); // Assuming max value is 1000
                        document.getElementById('gasLevelBar').style.width = `${percentage}%`;
                        
                        const indicator = document.getElementById('statusIndicator');
                        indicator.className = 'status-indicator';
                        
                        if (gasValue >= 1000) {
                            indicator.classList.add('status-critical');
                            indicator.innerHTML = '<span>⚠️ CRITICAL ALERT</span><span>DANGER</span>';
                            
                            // Auto turn off gas if in auto mode
                            if (autoMode && document.getElementById('gasFlowSwitch').checked) {
                                toggleGasFlow();
                                showNotification('Auto mode: Gas flow turned OFF due to critical level', 'warning');
                            }
                        } else if (gasValue >= 700) {
                            indicator.classList.add('status-warning');
                            indicator.innerHTML = '<span>⚠️ WARNING</span><span>ELEVATED</span>';
                        } else {
                            indicator.classList.add('status-normal');
                            indicator.innerHTML = '<span>✅ NORMAL</span><span>SAFE</span>';
                        }
                    } else {
                        document.getElementById('currentGasValue').textContent = '---';
                        document.getElementById('statusIndicator').innerHTML = '<span>No data available</span>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Failed to load latest reading', 'error');
                });
        }
        
        function loadReadings() {
            fetch(`${apiUrl}?action=get_readings&user_id=${userId}&limit=20`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const tbody = document.getElementById('readingsTableBody');
                        tbody.innerHTML = '';
                        
                        document.getElementById('totalReadings').textContent = data.data.length;
                        let alertCount = 0;
                        let totalValue = 0;
                        let maxValue = 0;
                        
                        data.data.forEach(reading => {
                            if (reading.alert == 1) alertCount++;
                            totalValue += parseInt(reading.gas_value);
                            maxValue = Math.max(maxValue, parseInt(reading.gas_value));
                            
                            const row = tbody.insertRow();
                            row.innerHTML = `
                                <td>${reading.reading_id}</td>
                                <td><strong>${reading.gas_value}</strong></td>
                                <td><span class="alert-badge ${reading.alert == 1 ? 'alert-yes' : 'alert-no'}">
                                    ${reading.alert == 1 ? '⚠️ YES' : '✓ NO'}
                                </span></td>
                                <td>${reading.reading_time}</td>
                                <td>
                                    <button 
                                        onclick="deleteReading(${reading.reading_id})" 
                                        class="delete-btn">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </td>
                            `;
                        });
                        
                        document.getElementById('totalAlerts').textContent = alertCount;
                        document.getElementById('avgValue').textContent = Math.round(totalValue / data.data.length);
                        document.getElementById('maxValue').textContent = maxValue;
                        
                        // Update chart with the latest readings
                        updateChart(data.data);
                        
                        if (data.data.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">No readings found</td></tr>';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Failed to load readings', 'error');
                });
        }
        
        function loadGasControl() {
            fetch(`${apiUrl}?action=get_control&user_id=${userId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('gasFlowSwitch').checked = data.gas_flow;
                        document.getElementById('autoModeSwitch').checked = data.auto_mode;
                        autoMode = data.auto_mode;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // showNotification('Failed to load control settings', 'error');
                });
        }
        
        function toggleGasFlow() {
            const gasFlow = document.getElementById('gasFlowSwitch').checked ? 1 : 0;
            
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('gas_flow', gasFlow);
            
            fetch(`${apiUrl}?action=set_control`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(gasFlow ? 'Gas flow turned ON' : 'Gas flow turned OFF', 'success');
                } else {
                    showNotification('Error updating control: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Failed to update control', 'error');
            });
        }
        
        function toggleAutoMode() {
            autoMode = document.getElementById('autoModeSwitch').checked;
            
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('auto_mode', autoMode ? 1 : 0);
            
            fetch(`${apiUrl}?action=set_control`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(autoMode ? 'Auto mode enabled' : 'Auto mode disabled', 'success');
                } else {
                    showNotification('Error updating control: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Failed to update control', 'error');
            });
        }

        function deleteReading(id) {
            if (!confirm("Are you sure you want to delete this reading?")) return;

            fetch(`${apiUrl}?action=delete_reading&reading_id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification("Reading deleted successfully!", "success");
                        loadReadings(); // refresh table
                    } else {
                        showNotification("Failed: " + data.message, "error");
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification("Failed to delete reading", "error");
                });
        }
    </script>
</body>
</html>