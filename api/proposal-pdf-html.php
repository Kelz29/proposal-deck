<?php
/**
 * Returns the full proposal as HTML for PDF generation (Dompdf).
 * No external dependencies; inline styles for compatibility.
 */
return <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; line-height: 1.4; color: #1f2937; margin: 18px; }
h1 { font-size: 22px; margin-bottom: 8px; }
h2 { font-size: 14px; font-weight: bold; border-bottom: 2px solid #111; padding-bottom: 4px; margin: 16px 0 8px; }
h3 { font-size: 12px; font-weight: bold; margin: 8px 0 4px; }
p { margin: 0 0 8px; }
ul, ol { margin: 0 0 8px; padding-left: 24px; }
li { margin-bottom: 2px; }
table { width: 100%; border-collapse: collapse; margin: 8px 0; font-size: 10px; }
th, td { border: 1px solid #111; padding: 6px 8px; text-align: left; }
th { background: #f3f4f6; font-weight: bold; }
.section { margin-bottom: 12px; }
.meta { color: #4b5563; font-size: 10px; margin-top: 16px; }
</style>
</head>
<body>
<div class="section" style="text-align:center;margin-bottom:24px;">
<p style="font-size:10px;text-transform:uppercase;color:#6b7280;">Project Proposal</p>
<h1>NFC Runner Attendance &amp; Rewards System</h1>
<p style="font-size:14px;color:#4b5563;">Custom Software Development &amp; Digital Solutions</p>
<p class="meta">Website: smartmacmane.dev &nbsp;|&nbsp; Email: sales@smartmacmane.co.za &nbsp;|&nbsp; Date: March 2026</p>
</div>

<h2>1. Executive Summary</h2>
<p>Smart Macmane proposes the development of a Runner Attendance Tracking and Reward System that uses NFC wristbands to digitally record participation during running events.</p>
<p>Each runner will receive a unique NFC wristband which acts as their digital identity within the system. When arriving at events, runners will simply tap their wristband on a scanning device, allowing the system to automatically record attendance and allocate participation points.</p>
<p>The platform will track runner engagement over time and categorise participants into achievement levels: Bronze, Silver, Gold, and Platinum. These levels will enable organisers to reward consistent participation through partner vouchers, incentives, and recognition programmes.</p>
<p>The solution will include: Runner registration platform; NFC wristband identity system; Event attendance tracking; Points and ranking automation; Admin dashboard with analytics and reports; Mobile scanning application for event check-ins.</p>
<p>The system is designed to support running clubs, community fitness groups, and organised running events while providing organisers with meaningful participation insights.</p>

<h2>2. Project Objectives</h2>
<ul>
<li>Digitally register runners and manage participant profiles</li>
<li>Assign and manage NFC wristbands</li>
<li>Record runner attendance during events</li>
<li>Automate participation points allocation</li>
<li>Track runner achievement levels</li>
<li>Provide organisers with real-time analytics and reporting</li>
<li>Enable reward and voucher programmes for engaged runners</li>
<li>Provide simple mobile check-in tools for event organisers</li>
</ul>

<h2>3. System Overview</h2>
<ol>
<li><strong>Runner Registration Platform</strong> – A web-based platform where runners create profiles and link their NFC wristbands.</li>
<li><strong>NFC Check-In System</strong> – A mobile scanning application used by event organisers to record attendance through wristband taps.</li>
<li><strong>Admin Dashboard</strong> – A central management platform for organisers to monitor attendance, manage runners, and generate reports.</li>
</ol>

<h2>4. Runner Registration System</h2>
<p>Runners will register through an online platform. Required: Full Name, Phone Number, Email Address, Emergency Contact Name, Emergency Contact Number. Recommended: Medical Conditions, Gender, Age / Date of Birth, Running Club. Optional: Instagram / Social Media handles. Each runner will receive a unique runner identification number.</p>

<h2>5. NFC Wristband System</h2>
<p>Each participant will receive an NFC wristband which acts as their digital attendance identity. Wristband linking: Runner registers; taps wristband on phone or scanning device; system reads unique NFC identifier; wristband becomes permanently linked to the runner profile. Once linked, the wristband identifies the runner during all events.</p>

<h2>6. Event Check-In Workflow</h2>
<p>On event days: Organisers open the check-in mobile application; runners tap their wristband on the NFC scanning device; the system records Runner ID, Event ID, time of check-in, attendance status. Duplicate check-ins are automatically prevented.</p>

<h2>7. Points &amp; Ranking System</h2>
<p>Participation points are allocated automatically. Run attendance: 1 point; Volunteering: 2 points; Collaboration / Special Run: 2 points. Achievement levels: Bronze 5, Silver 10, Gold 15, Platinum 20. When runners reach these levels the system notifies administrators so they can distribute reward vouchers.</p>

<h2>8. Lost Wristband Management</h2>
<p>If a runner loses their wristband: Admin searches for the runner profile; the old tag is marked Lost / Disabled; a new wristband is assigned; the runner's attendance history remains unchanged.</p>

<h2>9. Admin Dashboard</h2>
<p>Dashboard insights: Total registered runners, attendance per event and per runner, points leaderboard, level distribution, gender participation statistics, event analytics. Admin controls: Runner profile management, NFC tag inventory, event creation and management, attendance adjustments, multi-admin access, report exports.</p>

<h2>10. Reporting &amp; Analytics</h2>
<p>Reports include: Attendance per event and per runner, monthly participation reports, level distribution, gender participation, exportable Excel / CSV data.</p>

<h2>11. Technology Architecture</h2>
<p>Frontend: React + TypeScript. Backend: Python API. Database: MySQL. Mobile: Android NFC scanning application. Hosting: Secure cloud infrastructure.</p>

<h2>12. Project Timeline</h2>
<p>Estimated project duration: <strong>1 to 3 Months</strong>. This timeline allows for system design, development, testing, and deployment.</p>

<h2>13. Project Milestones</h2>
<p>Milestone 1 – System Design &amp; Architecture: R12,000. Milestone 2 – Runner Registration Platform: R15,000. Milestone 3 – NFC Tag Integration: R18,000. Milestone 4 – Event Check-In System: R18,000. Milestone 5 – Points &amp; Ranking Engine: R10,000. Milestone 6 – Admin Dashboard &amp; Reporting: R35,000. Milestone 7 – Testing &amp; Deployment: R12,000.</p>

<h2>14. Estimated Costs</h2>
<table>
<tr><th>Milestone</th><th style="text-align:right;">Cost</th></tr>
<tr><td>System Design &amp; Architecture</td><td style="text-align:right;">R12,000</td></tr>
<tr><td>Runner Registration Platform</td><td style="text-align:right;">R15,000</td></tr>
<tr><td>NFC Tag Integration</td><td style="text-align:right;">R18,000</td></tr>
<tr><td>Event Check-In System</td><td style="text-align:right;">R18,000</td></tr>
<tr><td>Points &amp; Ranking System</td><td style="text-align:right;">R10,000</td></tr>
<tr><td>Admin Dashboard &amp; Reporting</td><td style="text-align:right;">R35,000</td></tr>
<tr><td>Testing &amp; Deployment</td><td style="text-align:right;">R12,000</td></tr>
<tr style="font-weight:bold;background:#f3f4f6;"><td>Total</td><td style="text-align:right;">R120,000</td></tr>
</table>

<h2>15. Payment Structure</h2>
<p>40% Project Initiation – R48,000. 40% Mid-Project Milestone – R48,000. 20% Project Completion – R24,000.</p>

<h2>16. Optional Add-ons</h2>
<p>Runner Mobile App (Android &amp; iOS) R45,000; Runner personal progress dashboard R12,000; Automated voucher distribution R10,000; SMS notifications R7,000; Push notifications R6,000; Live leaderboard for events R8,000; Sponsor/partner reward management R15,000.</p>

<h2>17. Maintenance &amp; Support</h2>
<p>Optional support package: R1,500 per month. Includes: Hosting management, software updates, system monitoring, data backups, technical support.</p>

<h2>18. Ways of Working</h2>
<p>Smart Macmane will follow an Agile development approach. Progress updates every Monday or Tuesday. Primary communication: Slack. Meetings via Google Meet or Zoom where needed.</p>

<h2>19. Conclusion</h2>
<p>This platform will provide a modern digital infrastructure for running communities, allowing organisers to track participation, reward consistency, and build stronger engagement. The system is designed to be scalable, reliable, and simple to operate.</p>

<h2>Respondent signature</h2>
<p><strong>Signed by:</strong> {{SIGNATURE_NAME}} &nbsp;|&nbsp; <strong>Date:</strong> {{SIGNATURE_DATE}}</p>
<p style="margin-top:8px;">{{SIGNATURE_IMG}}</p>

<h2>Project Team</h2>
<p><strong>Kelello Makamane</strong> – Project Lead / Manager. Drives the project timeline, manages sprint deliverables, and facilitates direct communication between technical operations and business stakeholders.</p>
<p><strong>Donald Pakkies</strong> – Technical Lead. Oversees the core technical architecture, system design, and ensures the engineering standards provide a rock-solid foundation for the product.</p>
<p><strong>Kgotso Maine</strong> – Software Developer. Executes the full-stack development of the application features, writing the frontend interfaces, building the mobile applications, and implementing the core backend logic.</p>
<p class="meta" style="margin-top:24px;">Smart Macmane · sales@smartmacmane.co.za · smartmacmane.dev</p>
</body>
</html>
HTML;
