<template>
  <div class="min-h-screen bg-white text-gray-900 selection:bg-black selection:text-white overflow-x-hidden font-sans">
    <header class="sticky top-0 z-20 bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between print:static print:border-0">
      <a href="https://smartmacmane.dev" class="inline-flex items-center gap-2">
        <img src="/smart-macmane-logo.png" alt="Smart Macmane" class="h-10 w-10" />
        <span class="font-semibold text-sm hidden sm:inline">Smart Macmane</span>
      </a>
      <button
        type="button"
        @click="printDeck"
        class="print:hidden border-2 border-gray-900 px-4 py-2 text-sm font-semibold hover:bg-gray-900 hover:text-white transition-colors"
      >
        Print
      </button>
    </header>

    <main id="main-content" class="max-w-4xl mx-auto px-4 sm:px-6 pt-6 sm:pt-10 pb-24 sm:pb-32 space-y-10 print:max-w-none print:py-6 print:space-y-6 bottom-padding-safe">
      <!-- Cover -->
      <section class="text-center print:break-after-page">
        <p class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-2">Project Proposal</p>
        <h1 class="text-3xl sm:text-4xl font-bold mb-2">NFC Runner Attendance &amp; Rewards System</h1>
        <p class="text-lg text-gray-600 mb-6">Custom Software Development &amp; Digital Solutions</p>
        <p class="text-gray-700">Website: smartmacmane.dev</p>
        <p class="text-gray-700">Email: <a href="mailto:sales@smartmacmane.co.za" class="underline">sales@smartmacmane.co.za</a></p>
        <p class="text-gray-700 mt-2">Date: March 2026</p>
      </section>

      <!-- 1. Executive Summary -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">1. Executive Summary</h2>
        <p class="text-gray-800 mb-4">Smart Macmane proposes the development of a Runner Attendance Tracking and Reward System that uses NFC wristbands to digitally record participation during running events.</p>
        <p class="text-gray-800 mb-4">Each runner will receive a unique NFC wristband which acts as their digital identity within the system. When arriving at events, runners will simply tap their wristband on a scanning device, allowing the system to automatically record attendance and allocate participation points.</p>
        <p class="text-gray-800 mb-4">The platform will track runner engagement over time and categorise participants into achievement levels: Bronze, Silver, Gold, and Platinum. These levels will enable organisers to reward consistent participation through partner vouchers, incentives, and recognition programmes.</p>
        <p class="text-gray-800 mb-2">The solution will include:</p>
        <ul class="list-disc pl-6 space-y-1 text-gray-800 mb-4">
          <li>Runner registration platform</li>
          <li>NFC wristband identity system</li>
          <li>Event attendance tracking</li>
          <li>Points and ranking automation</li>
          <li>Admin dashboard with analytics and reports</li>
          <li>Mobile scanning application for event check-ins</li>
        </ul>
        <p class="text-gray-800">The system is designed to support running clubs, community fitness groups, and organised running events while providing organisers with meaningful participation insights.</p>
      </section>

      <!-- 2. Project Objectives -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">2. Project Objectives</h2>
        <p class="text-gray-800 mb-4">The key objectives of the system are:</p>
        <ul class="list-disc pl-6 space-y-2 text-gray-800">
          <li>Digitally register runners and manage participant profiles</li>
          <li>Assign and manage NFC wristbands</li>
          <li>Record runner attendance during events</li>
          <li>Automate participation points allocation</li>
          <li>Track runner achievement levels</li>
          <li>Provide organisers with real-time analytics and reporting</li>
          <li>Enable reward and voucher programmes for engaged runners</li>
          <li>Provide simple mobile check-in tools for event organisers</li>
        </ul>
      </section>

      <!-- 3. System Overview -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">3. System Overview</h2>
        <p class="text-gray-800 mb-4">The proposed system will consist of three main components:</p>
        <ol class="list-decimal pl-6 space-y-4 text-gray-800">
          <li><strong>Runner Registration Platform</strong> – A web-based platform where runners create profiles and link their NFC wristbands.</li>
          <li><strong>NFC Check-In System</strong> – A mobile scanning application used by event organisers to record attendance through wristband taps.</li>
          <li><strong>Admin Dashboard</strong> – A central management platform for organisers to monitor attendance, manage runners, and generate reports.</li>
        </ol>
      </section>

      <!-- 4. Runner Registration System -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">4. Runner Registration System</h2>
        <p class="text-gray-800 mb-4">Runners will register through an online platform.</p>
        <p class="font-semibold text-gray-800 mb-2">Information Collected</p>
        <p class="font-medium text-gray-700 mb-1">Required:</p>
        <ul class="list-disc pl-6 text-gray-800 mb-3">Full Name, Phone Number, Email Address, Emergency Contact Name, Emergency Contact Number</ul>
        <p class="font-medium text-gray-700 mb-1">Recommended:</p>
        <ul class="list-disc pl-6 text-gray-800 mb-3">Medical Conditions, Gender, Age / Date of Birth, Running Club</ul>
        <p class="font-medium text-gray-700 mb-1">Optional:</p>
        <ul class="list-disc pl-6 text-gray-800 mb-4">Instagram / Social Media handles</ul>
        <p class="text-gray-800">Each runner will receive a unique runner identification number in the system.</p>
      </section>

      <!-- 5. NFC Wristband System -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">5. NFC Wristband System</h2>
        <p class="text-gray-800 mb-4">Each participant will receive an NFC wristband which acts as their digital attendance identity.</p>
        <p class="font-semibold text-gray-800 mb-2">Wristband Linking Process</p>
        <ul class="list-disc pl-6 space-y-1 text-gray-800 mb-4">
          <li>Runner registers on the platform</li>
          <li>Runner taps the NFC wristband on their phone or scanning device</li>
          <li>The system reads the wristband's unique NFC identifier</li>
          <li>The wristband becomes permanently linked to the runner profile</li>
        </ul>
        <p class="text-gray-800">Once linked, the wristband will be used to identify the runner during all events.</p>
      </section>

      <!-- 6. Event Check-In Workflow -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">6. Event Check-In Workflow</h2>
        <p class="text-gray-800 mb-4">On event days the process will work as follows:</p>
        <ul class="list-disc pl-6 space-y-1 text-gray-800 mb-4">
          <li>Organisers open the check-in mobile application</li>
          <li>Runners tap their wristband on the NFC scanning device</li>
          <li>The system records: Runner ID, Event ID, Time of check-in, Attendance status</li>
        </ul>
        <p class="text-gray-800">Duplicate check-ins are automatically prevented.</p>
      </section>

      <!-- 7. Points & Ranking System -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">7. Points &amp; Ranking System</h2>
        <p class="text-gray-800 mb-4">Participation points will be automatically allocated based on event activity.</p>
        <div class="overflow-x-auto mb-4">
          <table class="w-full border border-gray-900 text-sm">
            <thead><tr class="bg-gray-100"><th class="border border-gray-900 px-3 py-2 text-left">Activity</th><th class="border border-gray-900 px-3 py-2 text-left">Points</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-900 px-3 py-2">Run attendance</td><td class="border border-gray-900 px-3 py-2">1 point</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Volunteering</td><td class="border border-gray-900 px-3 py-2">2 points</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Collaboration / Special Run</td><td class="border border-gray-900 px-3 py-2">2 points</td></tr>
            </tbody>
          </table>
        </div>
        <p class="font-semibold text-gray-800 mb-2">Achievement Levels</p>
        <div class="overflow-x-auto mb-4">
          <table class="w-full border border-gray-900 text-sm">
            <thead><tr class="bg-gray-100"><th class="border border-gray-900 px-3 py-2 text-left">Level</th><th class="border border-gray-900 px-3 py-2 text-left">Points Required</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-900 px-3 py-2">Bronze</td><td class="border border-gray-900 px-3 py-2">5</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Silver</td><td class="border border-gray-900 px-3 py-2">10</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Gold</td><td class="border border-gray-900 px-3 py-2">15</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Platinum</td><td class="border border-gray-900 px-3 py-2">20</td></tr>
            </tbody>
          </table>
        </div>
        <p class="text-gray-800">When runners reach these levels the system will notify administrators so they can distribute reward vouchers.</p>
      </section>

      <!-- 8. Lost Wristband Management -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">8. Lost Wristband Management</h2>
        <p class="text-gray-800 mb-4">If a runner loses their wristband:</p>
        <ul class="list-disc pl-6 space-y-1 text-gray-800 mb-4">
          <li>Admin searches for the runner profile</li>
          <li>The old tag is marked Lost / Disabled</li>
          <li>A new wristband is assigned</li>
          <li>The runner's attendance history remains unchanged</li>
        </ul>
        <p class="text-gray-800">This ensures runner data and participation history remain intact.</p>
      </section>

      <!-- 9. Admin Dashboard -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">9. Admin Dashboard</h2>
        <p class="text-gray-800 mb-4">The admin dashboard provides organisers with full system management capabilities.</p>
        <p class="font-semibold text-gray-800 mb-2">Dashboard Insights</p>
        <ul class="list-disc pl-6 text-gray-800 mb-4">Total registered runners, Attendance per event, Attendance per runner, Points leaderboard, Level distribution, Gender participation statistics, Event analytics</ul>
        <p class="font-semibold text-gray-800 mb-2">Admin Controls</p>
        <ul class="list-disc pl-6 text-gray-800">Runner profile management, NFC tag inventory management, Event creation and management, Attendance adjustments, Multi-admin access control, Report exports</ul>
      </section>

      <!-- 10. Reporting & Analytics -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">10. Reporting &amp; Analytics</h2>
        <p class="text-gray-800 mb-4">The platform will generate valuable operational reports including:</p>
        <ul class="list-disc pl-6 space-y-1 text-gray-800">Attendance per event, Attendance per runner, Monthly participation reports, Level distribution reports, Gender participation reports, Exportable Excel / CSV data</ul>
        <p class="text-gray-800 mt-4">These reports help organisers measure engagement and participation growth.</p>
      </section>

      <!-- 11. Technology Architecture -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">11. Technology Architecture</h2>
        <ul class="space-y-2 text-gray-800">
          <li><strong>Frontend:</strong> React + TypeScript</li>
          <li><strong>Backend:</strong> Python API</li>
          <li><strong>Database:</strong> MySQL</li>
          <li><strong>Mobile Application:</strong> Android NFC scanning application</li>
          <li><strong>Hosting:</strong> Secure cloud infrastructure</li>
        </ul>
      </section>

      <!-- 12. Project Timeline -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">12. Project Timeline</h2>
        <p class="text-gray-800 mb-4">Estimated project duration: <strong>1 to 3 Months</strong></p>
        <p class="text-gray-800">This timeline allows for system design, development, testing, and deployment.</p>
      </section>

      <!-- 13. Project Milestones -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">13. Project Milestones</h2>
        <div class="space-y-4">
          <div class="border border-gray-900 p-4">
            <h3 class="font-bold text-gray-900">Milestone 1: System Design &amp; Architecture</h3>
            <p class="text-gray-600 text-sm mb-2">Cost: R12,000</p>
            <p class="text-gray-800 text-sm">Deliverables: System architecture, Database structure, NFC integration planning, User interface wireframes</p>
          </div>
          <div class="border border-gray-900 p-4">
            <h3 class="font-bold text-gray-900">Milestone 2: Runner Registration Platform</h3>
            <p class="text-gray-600 text-sm mb-2">Cost: R15,000</p>
            <p class="text-gray-800 text-sm">Deliverables: Runner registration portal, Profile management system, Unique runner ID generation</p>
          </div>
          <div class="border border-gray-900 p-4">
            <h3 class="font-bold text-gray-900">Milestone 3: NFC Tag Integration</h3>
            <p class="text-gray-600 text-sm mb-2">Cost: R18,000</p>
            <p class="text-gray-800 text-sm">Deliverables: Wristband linking system, Tag inventory management, Tag replacement process</p>
          </div>
          <div class="border border-gray-900 p-4">
            <h3 class="font-bold text-gray-900">Milestone 4: Event Check-In System</h3>
            <p class="text-gray-600 text-sm mb-2">Cost: R18,000</p>
            <p class="text-gray-800 text-sm">Deliverables: NFC mobile scanning application, Event attendance logging, Duplicate check-in prevention</p>
          </div>
          <div class="border border-gray-900 p-4">
            <h3 class="font-bold text-gray-900">Milestone 5: Points &amp; Ranking Engine</h3>
            <p class="text-gray-600 text-sm mb-2">Cost: R10,000</p>
            <p class="text-gray-800 text-sm">Deliverables: Points allocation engine, Bronze / Silver / Gold / Platinum logic, Runner progression tracking</p>
          </div>
          <div class="border border-gray-900 p-4">
            <h3 class="font-bold text-gray-900">Milestone 6: Admin Dashboard &amp; Reporting</h3>
            <p class="text-gray-600 text-sm mb-2">Cost: R35,000</p>
            <p class="text-gray-800 text-sm">Deliverables: Admin dashboard, Runner management tools, Attendance analytics, Reporting tools, Excel export</p>
          </div>
          <div class="border border-gray-900 p-4">
            <h3 class="font-bold text-gray-900">Milestone 7: Testing &amp; Deployment</h3>
            <p class="text-gray-600 text-sm mb-2">Cost: R12,000</p>
            <p class="text-gray-800 text-sm">Deliverables: System testing, NFC reliability testing, Production deployment, Admin training</p>
          </div>
        </div>
      </section>

      <!-- 14. Estimated Costs (Total Project Investment) -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">14. Estimated Costs</h2>
        <div class="overflow-x-auto">
          <table class="w-full border border-gray-900 text-sm">
            <thead><tr class="bg-gray-100"><th class="border border-gray-900 px-3 py-2 text-left">Milestone</th><th class="border border-gray-900 px-3 py-2 text-right">Cost</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-900 px-3 py-2">System Design &amp; Architecture</td><td class="border border-gray-900 px-3 py-2 text-right">R12,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Runner Registration Platform</td><td class="border border-gray-900 px-3 py-2 text-right">R15,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">NFC Tag Integration</td><td class="border border-gray-900 px-3 py-2 text-right">R18,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Event Check-In System</td><td class="border border-gray-900 px-3 py-2 text-right">R18,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Points &amp; Ranking System</td><td class="border border-gray-900 px-3 py-2 text-right">R10,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Admin Dashboard &amp; Reporting</td><td class="border border-gray-900 px-3 py-2 text-right">R35,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Testing &amp; Deployment</td><td class="border border-gray-900 px-3 py-2 text-right">R12,000</td></tr>
              <tr class="bg-gray-100 font-bold"><td class="border border-gray-900 px-3 py-2">Total</td><td class="border border-gray-900 px-3 py-2 text-right">R120,000</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- 15. Payment Structure -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">15. Payment Structure</h2>
        <ul class="space-y-2 text-gray-800">
          <li><strong>40% Project Initiation</strong> – R48,000</li>
          <li><strong>40% Mid-Project Milestone</strong> – R48,000</li>
          <li><strong>20% Project Completion</strong> – R24,000</li>
        </ul>
      </section>

      <!-- 16. Optional Add-ons -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">16. Optional Add-ons</h2>
        <p class="text-gray-800 mb-4">The following additional features can be implemented if required:</p>
        <div class="overflow-x-auto">
          <table class="w-full border border-gray-900 text-sm">
            <thead><tr class="bg-gray-100"><th class="border border-gray-900 px-3 py-2 text-left">Feature</th><th class="border border-gray-900 px-3 py-2 text-right">Cost</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-900 px-3 py-2">Runner Mobile App (Android &amp; iOS)</td><td class="border border-gray-900 px-3 py-2 text-right">R45,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Runner personal progress dashboard</td><td class="border border-gray-900 px-3 py-2 text-right">R12,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Automated voucher distribution system</td><td class="border border-gray-900 px-3 py-2 text-right">R10,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">SMS notifications</td><td class="border border-gray-900 px-3 py-2 text-right">R7,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Push notifications</td><td class="border border-gray-900 px-3 py-2 text-right">R6,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Live leaderboard screen for events</td><td class="border border-gray-900 px-3 py-2 text-right">R8,000</td></tr>
              <tr><td class="border border-gray-900 px-3 py-2">Sponsor/partner reward management system</td><td class="border border-gray-900 px-3 py-2 text-right">R15,000</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- 17. Maintenance & Support -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">17. Maintenance &amp; Support</h2>
        <p class="text-gray-800 mb-4">Optional support package: <strong>R1,500 per month</strong></p>
        <p class="text-gray-800 mb-2">Includes:</p>
        <ul class="list-disc pl-6 text-gray-800">Hosting management, Software updates, System monitoring, Data backups, Technical support</ul>
      </section>

      <!-- 18. Ways of Working -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">18. Ways of Working</h2>
        <p class="text-gray-800 mb-4">Smart Macmane will follow an Agile development approach to ensure continuous collaboration and transparency throughout the project.</p>
        <p class="font-semibold text-gray-800 mb-2">Agile Development</p>
        <p class="text-gray-800 mb-4">The system will be developed in iterative cycles, allowing components to be built and reviewed progressively. This enables faster feedback and continuous improvement.</p>
        <p class="font-semibold text-gray-800 mb-2">Weekly Progress Reporting</p>
        <p class="text-gray-800 mb-2">Progress updates will be provided every Monday or Tuesday. Reports will include: Completed work, Current development progress, Upcoming tasks, Any blockers requiring input</p>
        <p class="font-semibold text-gray-800 mb-2">Communication Platform</p>
        <p class="text-gray-800 mb-2">The primary communication channel will be Slack. Slack will be used for: Project discussions, Quick clarifications, Sharing updates, Feedback and approvals</p>
        <p class="text-gray-800">Where necessary, meetings may be scheduled via Google Meet or Zoom.</p>
      </section>

      <!-- 19. Conclusion -->
      <section class="print:break-inside-avoid">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-4">19. Conclusion</h2>
        <p class="text-gray-800 mb-4">This platform will provide a modern digital infrastructure for running communities, allowing organisers to track participation, reward consistency, and build stronger engagement within their events.</p>
        <p class="text-gray-800">The system is designed to be scalable, reliable, and simple to operate, ensuring organisers can focus on community building while the technology manages attendance and analytics.</p>
      </section>

      <!-- Project Team (unchanged) -->
      <section class="print:break-inside-avoid print:break-before-page">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-6">Project Team</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="border-2 border-gray-900 p-6 bg-white">
            <div class="p-4 bg-gray-100 border-2 border-gray-900 inline-block mb-4"><Briefcase class="w-8 h-8 text-gray-900" stroke-width="2" /></div>
            <h3 class="text-lg font-bold mb-1">Kelello Makamane</h3>
            <p class="text-sm font-semibold text-gray-500 uppercase mb-2">Project Lead / Manager</p>
            <p class="text-gray-700 text-sm">Drives the project timeline, manages sprint deliverables, and facilitates direct communication between technical operations and business stakeholders.</p>
          </div>
          <div class="border-2 border-gray-900 p-6 bg-gray-900 text-white">
            <div class="p-4 bg-white border-2 border-white inline-block mb-4"><User class="w-8 h-8 text-gray-900" stroke-width="2" /></div>
            <h3 class="text-lg font-bold mb-1">Donald Pakkies</h3>
            <p class="text-sm font-semibold text-gray-400 uppercase mb-2">Technical Lead</p>
            <p class="text-gray-300 text-sm">Oversees the core technical architecture, system design, and ensures the engineering standards provide a rock-solid foundation for the product.</p>
          </div>
          <div class="border-2 border-gray-900 p-6 bg-gray-100">
            <div class="p-4 bg-white border-2 border-gray-900 inline-block mb-4"><Code class="w-8 h-8 text-gray-900" stroke-width="2" /></div>
            <h3 class="text-lg font-bold mb-1">Kgotso Maine</h3>
            <p class="text-sm font-semibold text-gray-500 uppercase mb-2">Software Developer</p>
            <p class="text-gray-700 text-sm">Executes the full-stack development of the application features, writing the frontend interfaces, building the mobile applications, and implementing the core backend logic required to assemble the platform.</p>
          </div>
        </div>
      </section>

      <!-- Accept & Sign (print hidden) -->
      <section class="print:hidden border-2 border-gray-900 p-6 sm:p-8">
        <h2 class="text-xl font-bold border-b-2 border-gray-900 pb-2 mb-6">Accept this proposal</h2>
        <p class="text-gray-700 mb-6">Complete all fields below and sign to accept or decline this proposal. Your response will be sent to Smart Macmane.</p>
        <form @submit.prevent="submitResponse" class="space-y-5">
          <div>
            <label for="resp-name" class="block text-sm font-semibold text-gray-700 mb-1">Full name <span class="text-red-600">*</span></label>
            <input id="resp-name" v-model="form.name" type="text" required class="w-full border-2 border-gray-900 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2" />
          </div>
          <div>
            <label for="resp-date" class="block text-sm font-semibold text-gray-700 mb-1">Date <span class="text-red-600">*</span></label>
            <input id="resp-date" v-model="form.date" type="date" required class="w-full border-2 border-gray-900 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2" />
          </div>
          <div>
            <label for="resp-email" class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-600">*</span></label>
            <input id="resp-email" v-model="form.email" type="email" required class="w-full border-2 border-gray-900 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2" />
          </div>
          <div>
            <label for="resp-phone" class="block text-sm font-semibold text-gray-700 mb-1">Phone <span class="text-red-600">*</span></label>
            <input id="resp-phone" v-model="form.phone" type="tel" required class="w-full border-2 border-gray-900 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2" />
          </div>
          <div>
            <label for="resp-company" class="block text-sm font-semibold text-gray-700 mb-1">Company <span class="text-red-600">*</span></label>
            <input id="resp-company" v-model="form.company" type="text" required class="w-full border-2 border-gray-900 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2" />
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Signature <span class="text-red-600">*</span></label>
            <div class="border-2 border-gray-900 bg-gray-50">
              <canvas ref="canvasEl" class="block w-full touch-none cursor-crosshair" width="600" height="200" @mousedown="startDraw" @mousemove="draw" @mouseup="endDraw" @mouseleave="endDraw" @touchstart.prevent="startDrawTouch" @touchmove.prevent="drawTouch" @touchend.prevent="endDraw" />
            </div>
            <button type="button" class="mt-2 text-sm font-semibold text-gray-600 hover:text-gray-900 underline" @click="clearCanvas">Clear signature</button>
          </div>

          <div>
            <span class="block text-sm font-semibold text-gray-700 mb-3">Your decision <span class="text-red-600">*</span></span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <label
                class="flex items-center gap-4 p-4 border-2 rounded-lg cursor-pointer transition-colors"
                :class="form.action === 'accept' ? 'border-gray-900 bg-gray-100 ring-2 ring-gray-900 ring-offset-2' : 'border-gray-300 hover:border-gray-500'"
              >
                <input v-model="form.action" type="radio" value="accept" class="sr-only" />
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2" :class="form.action === 'accept' ? 'border-gray-900 bg-gray-900 text-white' : 'border-gray-400'">
                  <svg v-if="form.action === 'accept'" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                </span>
                <div>
                  <span class="block font-semibold text-gray-900">Accept</span>
                  <span class="block text-sm text-gray-600">I accept this proposal as set out.</span>
                </div>
              </label>
              <label
                class="flex items-center gap-4 p-4 border-2 rounded-lg cursor-pointer transition-colors"
                :class="form.action === 'reject' ? 'border-gray-900 bg-gray-100 ring-2 ring-gray-900 ring-offset-2' : 'border-gray-300 hover:border-gray-500'"
              >
                <input v-model="form.action" type="radio" value="reject" class="sr-only" />
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2" :class="form.action === 'reject' ? 'border-gray-900 bg-gray-900 text-white' : 'border-gray-400'">
                  <svg v-if="form.action === 'reject'" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                </span>
                <div>
                  <span class="block font-semibold text-gray-900">Decline</span>
                  <span class="block text-sm text-gray-600">I'm declining at this time.</span>
                </div>
              </label>
            </div>
          </div>

          <div v-if="form.action === 'reject'" class="space-y-3 rounded-lg border-2 border-amber-200 bg-amber-50 p-4">
            <p class="text-sm text-amber-900 font-medium">Before you decline: the figures in this proposal are estimates only. Final costs can be lower or higher depending on scope. We can also focus on what you need now and move other items to a later phase. If you'd like to discuss options, get in touch.</p>
            <div>
              <label for="resp-reasons" class="block text-sm font-semibold text-gray-700 mb-1">Reason(s) for declining <span class="text-red-600">*</span></label>
              <textarea
                id="resp-reasons"
                v-model="form.rejection_reasons"
                required
                rows="4"
                class="w-full border-2 border-gray-900 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
                placeholder="Please tell us why you're declining (e.g. budget, timing, other priorities). This helps us improve."
              />
            </div>
          </div>
          <div class="rounded-lg border-2 border-gray-200 bg-gray-50 p-4">
            <label class="flex items-start gap-3 cursor-pointer">
              <input v-model="form.consent" type="checkbox" required class="mt-1 h-4 w-4 border-2 border-gray-900 rounded focus:ring-2 focus:ring-gray-900" />
              <span class="text-sm text-gray-800">By submitting, you agree to our <RouterLink :to="{ path: '/privacy', query: token ? { token } : {} }" class="underline font-medium text-gray-900">Privacy notice</RouterLink>: we will use your name, email, phone, company, signature and response to process your decision and follow up. We do not sell your data.</span>
            </label>
          </div>
          <p v-if="submitMessage && !submitModal" :class="submitSuccess ? 'text-green-700' : 'text-red-700'" class="font-medium text-sm" role="status" aria-live="polite">{{ submitMessage }}</p>
          <div class="flex flex-wrap items-center gap-3">
            <button type="submit" :disabled="submitLoading" class="w-full sm:w-auto border-2 border-gray-900 bg-gray-900 text-white px-8 py-3 font-bold hover:bg-gray-800 disabled:opacity-60 transition-colors">Submit response</button>
            <button v-if="submitMessage && !submitSuccess && !submitLoading" type="button" @click="submitResponse" class="border-2 border-gray-900 px-6 py-3 font-bold hover:bg-gray-100 transition-colors">Try again</button>
          </div>
        </form>
      </section>
    </main>

    <!-- Loading / success modals (accessibility: aria-modal, focus trap) -->
    <Teleport to="body">
      <div v-if="submitModal === 'loading'" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="modal-loading-title">
        <div class="bg-white border-2 border-gray-900 p-8 max-w-sm w-full text-center" ref="modalLoadingEl">
          <div class="inline-block h-10 w-10 border-2 border-gray-900 border-t-transparent rounded-full animate-spin mb-4" aria-hidden="true" />
          <p id="modal-loading-title" class="font-semibold text-gray-900">Sending your response…</p>
        </div>
      </div>
      <div v-if="submitModal === 'success'" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="modal-success-title" aria-describedby="modal-success-desc">
        <div class="bg-white border-2 border-gray-900 p-8 max-w-md w-full text-center" ref="modalSuccessEl">
          <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-green-100 text-green-700 mb-4" aria-hidden="true"><CircleCheck class="w-8 h-8" /></div>
          <h3 id="modal-success-title" class="font-bold text-gray-900 text-lg mb-2">Response received</h3>
          <p id="modal-success-desc" class="text-gray-700 mb-6">Sit back and wait for the next steps from the Smart Macmane team. We'll be in touch soon.</p>
          <button type="button" ref="modalSuccessBtn" @click="onSuccessDone" class="w-full border-2 border-gray-900 bg-gray-900 text-white px-6 py-3 font-semibold hover:bg-gray-800 transition-colors">Done</button>
        </div>
      </div>
    </Teleport>

    <!-- Footer with privacy link -->
    <footer class="print:hidden border-t border-gray-200 mt-10 py-4 px-4 text-center text-sm text-gray-600">
      <RouterLink :to="{ path: '/privacy', query: token ? { token } : {} }" class="underline hover:text-gray-900">Privacy notice</RouterLink>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, nextTick } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { RouterLink } from 'vue-router';
import { Briefcase, User, Code, CircleCheck } from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();
const token = route.params.token;
const API_BASE = import.meta.env.VITE_API_URL || '';

const proposalEmail = ref('');
const canvasEl = ref(null);
const isDrawing = ref(false);
const lastX = ref(0);
const lastY = ref(0);
const ctx = ref(null);

const form = ref({
  name: '',
  date: formatToday(),
  email: '',
  phone: '',
  company: '',
  action: 'accept',
  rejection_reasons: '',
  consent: false,
});
const submitLoading = ref(false);
const submitMessage = ref('');
const submitSuccess = ref(false);
const submitModal = ref(null);
const modalSuccessBtn = ref(null);

function formatToday() {
  const d = new Date();
  return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
}

onMounted(async () => {
  await nextTick();
  if (canvasEl.value) {
    ctx.value = canvasEl.value.getContext('2d');
    if (ctx.value) {
      ctx.value.strokeStyle = '#111';
      ctx.value.lineWidth = 2;
      ctx.value.lineCap = 'round';
    }
  }
  if (token) {
    try {
      const res = await fetch(`${API_BASE}/api/get-proposal.php?token=${encodeURIComponent(token)}`);
      const data = await res.json().catch(() => ({}));
      if (data.found && data.email) proposalEmail.value = data.email;
    } catch (_) {}
  }
});

watch(proposalEmail, (email) => {
  if (email && !form.value.email) form.value.email = email;
}, { immediate: true });

function getPos(e) {
  const rect = canvasEl.value.getBoundingClientRect();
  const scaleX = canvasEl.value.width / rect.width;
  const scaleY = canvasEl.value.height / rect.height;
  return { x: (e.clientX - rect.left) * scaleX, y: (e.clientY - rect.top) * scaleY };
}
function startDraw(e) {
  isDrawing.value = true;
  const { x, y } = getPos(e);
  lastX.value = x;
  lastY.value = y;
}
function draw(e) {
  if (!isDrawing.value || !ctx.value) return;
  const { x, y } = getPos(e);
  ctx.value.beginPath();
  ctx.value.moveTo(lastX.value, lastY.value);
  ctx.value.lineTo(x, y);
  ctx.value.stroke();
  lastX.value = x;
  lastY.value = y;
}
function endDraw() {
  isDrawing.value = false;
}
function startDrawTouch(e) {
  if (e.touches.length) {
    const t = e.touches[0];
    const rect = canvasEl.value.getBoundingClientRect();
    const scaleX = canvasEl.value.width / rect.width;
    const scaleY = canvasEl.value.height / rect.height;
    lastX.value = (t.clientX - rect.left) * scaleX;
    lastY.value = (t.clientY - rect.top) * scaleY;
    isDrawing.value = true;
  }
}
function drawTouch(e) {
  if (!isDrawing.value || !ctx.value || !e.touches.length) return;
  const t = e.touches[0];
  const rect = canvasEl.value.getBoundingClientRect();
  const scaleX = canvasEl.value.width / rect.width;
  const scaleY = canvasEl.value.height / rect.height;
  const x = (t.clientX - rect.left) * scaleX;
  const y = (t.clientY - rect.top) * scaleY;
  ctx.value.beginPath();
  ctx.value.moveTo(lastX.value, lastY.value);
  ctx.value.lineTo(x, y);
  ctx.value.stroke();
  lastX.value = x;
  lastY.value = y;
}
function clearCanvas() {
  if (!canvasEl.value || !ctx.value) return;
  ctx.value.clearRect(0, 0, canvasEl.value.width, canvasEl.value.height);
}

function isCanvasBlank() {
  if (!canvasEl.value || !ctx.value) return true;
  const imageData = ctx.value.getImageData(0, 0, canvasEl.value.width, canvasEl.value.height);
  const data = imageData.data;
  for (let i = 3; i < data.length; i += 4) {
    if (data[i] > 0) return false;
  }
  return true;
}

async function submitResponse() {
  if (isCanvasBlank()) {
    submitMessage.value = 'Please sign in the signature box.';
    submitSuccess.value = false;
    return;
  }
  if (form.value.action === 'reject' && !form.value.rejection_reasons.trim()) {
    submitMessage.value = 'Please provide a reason for declining.';
    submitSuccess.value = false;
    return;
  }
  submitMessage.value = '';
  submitLoading.value = true;
  submitModal.value = 'loading';
  try {
    const signature_data_url = canvasEl.value.toDataURL('image/png');
    const res = await fetch(`${API_BASE}/api/submit-response.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action: form.value.action,
        name: form.value.name.trim(),
        date: form.value.date,
        email: form.value.email.trim(),
        phone: form.value.phone.trim(),
        company: form.value.company.trim(),
        signature_data_url,
        rejection_reasons: form.value.rejection_reasons.trim() || undefined,
        proposal_token: token || undefined,
        proposal_email: proposalEmail.value || undefined,
      }),
    });
    let data = {};
    try {
      const text = await res.text();
      if (text) data = JSON.parse(text);
    } catch (_) {
      data = {};
    }
    if (res.ok && (data.ok === true || (res.status === 200 && !data.error))) {
      submitSuccess.value = true;
      submitModal.value = 'success';
      submitMessage.value = data.message || 'Thank you. Your response has been sent.';
      nextTick(() => { modalSuccessBtn.value?.focus(); });
    } else {
      submitSuccess.value = false;
      submitModal.value = null;
      submitMessage.value = data.error || data.message || 'Something went wrong. Please try again.';
    }
  } catch (_) {
    submitSuccess.value = false;
    submitModal.value = null;
    submitMessage.value = 'Something went wrong. Please try again.';
  } finally {
    submitLoading.value = false;
  }
}

function printDeck() {
  window.print();
}

function clearFormAndRedirect() {
  form.value = {
    name: '',
    date: formatToday(),
    email: '',
    phone: '',
    company: '',
    action: 'accept',
    rejection_reasons: '',
    consent: false,
  };
  submitMessage.value = '';
  submitModal.value = null;
  clearCanvas();
  router.push('/');
}

function onSuccessDone() {
  clearFormAndRedirect();
}
</script>

<style scoped>
/* Prevent bottom section from being cut off on small viewports and notched devices */
.bottom-padding-safe {
  padding-bottom: max(6rem, env(safe-area-inset-bottom, 0px) + 4rem);
}
@media print {
  .bottom-padding-safe {
    padding-bottom: 1.5rem;
  }
  section {
    break-inside: avoid;
    page-break-inside: avoid;
  }
}
</style>
