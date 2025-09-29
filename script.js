function updateDashboard() {
    fetch('get_data.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            window.rtoStartTimestamp = data.rto.start_timestamp;
            window.rtoTargetDurationMs = data.rto.target_duration_ms;
            window.rtoSection5Time = data.rto.section5_time || 'Not Set';

            // Debug: Log timestamps
            console.log('Start Timestamp:', window.rtoStartTimestamp);
            console.log('Current Time (Client):', Date.now());
            console.log('Target Duration (ms):', window.rtoTargetDurationMs);
            console.log('Full Data:', data); // Log full data for debugging

            updateRtoDisplay();

            // Update debug-section5
            document.getElementById('debug-section5').innerText = `Section 5 Time (Raw): ${window.rtoSection5Time}`;

            // Table headers (Sections as top row)
            let table = document.getElementById('dashboard-table');
            let thead = table.querySelector('thead tr');
            thead.innerHTML = '<th>Branch</th>'; // Left column header
            let sections = [
                {num: '1', title: 'Pre-Downtime (Before commencing DR drill)'},
                {num: '2', title: 'BCP-DR Coordinator to verify pre-downtime all completed'},
                {num: '3', title: 'DR Sandakan Activated (RTO Started)'},
                {num: '3.1', title: 'https://apps.sabah.gov.my'},
                {num: '3.2', title: 'https://egjpkn.sabah.gov.my'},
                {num: '3.3', title: 'https://epukonsamof.sabah.gov.my'},
                {num: '3.4', title: 'https://cukaijualannegeri.sabah.gov.my'},
                {num: '3.5', title: 'https://semakan-bayaran.sabah.gov.my'},
                {num: '3.6', title: 'https://centralcode.sabah.gov.my'},
                {num: '3.8', title: 'https://paycentre.sabah.gov.my'},
                {num: '3.7', title: 'https://sisvot.sabah.gov.my'},
                {num: '3.9', title: 'https://pol.sabah.gov.my'},
                {num: '3.10', title: 'http://jbnapps.sabah.gov.my'},
                {num: '3.11', title: 'http://acc-api.sabah.gov.my (RTO End)'},
                {num: '4', title: 'DRC Sandakan Deactivated'},
                {num: '5', title: 'SabahNet switch back (Updated by BIPD)'}
            ];
            sections.forEach(sec => {
                thead.innerHTML += `<th>${sec.num} ${sec.title}</th>`;
            });

            // Table body (Branches as rows)
            let tbody = table.querySelector('tbody');
            tbody.innerHTML = '';
            data.branches.forEach(branch => {
                let row = `<tr><td>${branch}</td>`; // Branch as first column
                sections.forEach(sec => {
                    let status = (sec.num === '5') ? (data.rto.section5_time ? 'Test completed' : 'Pending') : data.data[branch][sec.num] || 'Pending';
                    let timestamp = (sec.num === '5' && data.rto.section5_time) ? data.rto.section5_time : (data.data[branch][sec.num].timestamp || '');
                    row += `<td>${status}${timestamp ? '<br><small>' + timestamp + '</small>' : ''}</td>`;
                });
                tbody.innerHTML += row + '</tr>';
            });

            // Branch progress
            let progressDiv = document.getElementById('progress-bars');
            progressDiv.innerHTML = '<h2>Progress per Branch</h2>';
            data.branches.forEach(branch => {
                let prog = data.data[branch].progress;
                progressDiv.innerHTML += `<div>${branch}: <div class="progress-bar" style="width: ${prog}%">${prog}%</div></div>`;
            });

            // Testers progress
            let testersTbody = document.getElementById('testers-tbody');
            testersTbody.innerHTML = '';
            data.testers.forEach(tester => {
                testersTbody.innerHTML += `<tr><td>${tester.name}</td><td>${tester.branch}</td><td><div class="progress-bar" style="width: ${tester.progress}%">${tester.progress}%</div></td></tr>`;
            });
        })
        .catch(error => {
            console.error('Error fetching data:', error);
            document.getElementById('debug-section5').innerText = 'Error: ' + error.message;
        });

    setTimeout(updateDashboard, 10000);
}

function updateRtoDisplay() {
    let rtoElement = document.getElementById('rto-display');
    let progressElement = document.getElementById('rto-progress');
    if (!rtoElement || !progressElement) return;

    if (!window.rtoStartTimestamp) {
        rtoElement.innerText = `RTO Elapsed: 00:00:00 | Remaining: 03:00:00 | Section 5 Time: ${window.rtoSection5Time}`;
        progressElement.style.width = '100%';
        progressElement.style.backgroundColor = '#4caf50';
        progressElement.innerText = '03:00:00 Remaining';
        return;
    }

    let now = Date.now();
    let elapsedMs = Math.max(0, now - window.rtoStartTimestamp);
    let remainingMs = Math.max(0, window.rtoTargetDurationMs - elapsedMs);
    let elapsed = formatTime(elapsedMs / 1000);
    let remaining = formatTime(remainingMs / 1000);
    rtoElement.innerText = `RTO Elapsed: ${elapsed} | Remaining: ${remaining} | Section 5 Time: ${window.rtoSection5Time}`;

    let progressPercent = (remainingMs / window.rtoTargetDurationMs) * 100;
    progressElement.style.width = `${progressPercent}%`;
    progressElement.innerText = `${remaining} Remaining`;
    if (remainingMs > 3600000) {
        progressElement.style.backgroundColor = '#4caf50'; // green
    } else if (remainingMs > 1800000) {
        progressElement.style.backgroundColor = '#ffc107'; // yellow
    } else {
        progressElement.style.backgroundColor = '#dc3545'; // red
    }

    // Debug: Log times
    console.log('Elapsed (ms):', elapsedMs);
    console.log('Remaining (ms):', remainingMs);
}

function updateRtoTimer() {
    updateRtoDisplay();
    setTimeout(updateRtoTimer, 1000);
}

function formatTime(seconds) {
    let h = Math.floor(seconds / 3600);
    let m = Math.floor((seconds % 3600) / 60);
    let s = Math.floor(seconds % 60);
    return `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
}

function updateUserProgress(user_id) {
    fetch('get_data.php')
        .then(response => response.json())
        .then(data => {
            let tester = data.testers.find(t => t.id == user_id);
            if (tester) {
                document.getElementById('user-progress').innerHTML = `<div class="progress-bar" style="width: ${tester.progress}%">${tester.progress}% Completed</div>`;
            }
        })
        .catch(error => console.error('Error updating user progress:', error));
}

updateRtoTimer();