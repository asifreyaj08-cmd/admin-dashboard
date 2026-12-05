 <x-layout title="Dashboard">

  {{-- Header --}}
    <header class="topbar">
        <div class="brand" bgcolor="#FFFFFF" height=76px width=50px>
             <!-- Menu Button -->
            <button class="menu-btn" id="menu-btn" type="button" aria-label="Close menu" aria-controls="sidebar" aria-expanded="true">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#00B050" stroke-width="1" stroke-linecap="round" corner-radius="7"><path d="M4 6h16M4 12h16M4 18h16"/></svg>

            </button>
            <image src="/image/Jamia_Logo.png" alt="Jamia Millia Islamia Logo" width="400" height="40" style="margin-left: 40px; margin-top: 0px;" margin-bottom: 20px;>
         </div>

          <form class="session" method="GET" action="{{ url()->current() }}">
            <div>
                <label for="session">ACADEMIC SESSION</label>
                <select id="session" name="session">
                    @foreach ($sessions ?? ['2026-2027', '2025-2026', '2024-2025', '2023-2024', '2022-2023'] as $s)
                        <option value="{{ $s }}" @selected(($currentSession ?? '2026-2027') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-update">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>
                Update
            </button>
        </form>

        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header" bgcolor="#FFFFFF" height=76px width=50px>
                <div class="sidebar-logo">
                    <img src="/image/JMI_Logo.png" alt="Jamia Millia Islamia Logo">
                </div>
                <div class="sidebar-title">
                    <h2>JMI University</h2>
                    <p>Admin Portal</p>
                </div>
            </div>
            <a href="#">Dashboard</a>
             <div class="sidebar-faculty">
              <button
                  class="faculty-toggle"
                  id="department-toggle"
                  type="button"
                  aria-controls="department-list"
                  aria-expanded="false"
              >
                  Departments
              </button>
             <ul class="sidebar-sublist" id="department-list" hidden>
                  <li>Department Of Adult And Continuing Education And Extension</li>
                  <li>Department Of Applied Art</li>
                  <li>Department Of Applied Sciences & Humanities</li>
                  <li>Department Of Arabic</li>
                  <li>Department Of Architecture</li>
                  <li>Department Of Art Education</li>
                  <li>Department Of Art History & Art Appreciation</li>
                  <li>Department Of Biosciences</li>
                  <li>Department Of Biotechnology</li>
                  <li>Department Of Chemistry</li>
                  <li>Department Of Civil Engineering</li>
                  <li>Department Of Commerce And Business Studies</li>
                  <li>Department Of Computer Engineering</li>
                  <li>Department Of Computer Science</li>
                  <li>Department Of Design And Innovation</li>
                  <li>Department Of Economics</li>
                  <li>Department Of Educational Studies</li>
                  <li>Department Of Electrical Engineering</li>
                  <li>Department Of Electronics & Communication Engineering</li>
                  <li>Department Of Environmental Science</li>
                  <li>Department Of English</li>
                  <li>Department Of Foreign Languages</li>
                  <li>Department Of Geography</li>
                  <li>Department Of Graphic Art</li>
                  <li>Department Of Hindi</li>
                  <li>Department Of History And Culture</li>
                  <li>Department Of Hospital Management And Hospice Studies</li>
                  <li>Department Of Islamic Studies</li>
                  <li>Department Of Mathematics</li>
                  <li>Department Of Mechanical Engineering</li>
                  <li>Department Of Management Studies</li>
                  <li>Department Of Painting</li>
                  <li>Department Of Persian</li>
                  <li>Department Of Physics</li>
                  <li>Department Of Political Science</li>
                  <li>Department Of Psychology</li>
                  <li>Department Of Sanskrit</li>
                  <li>Department Of Sculpture</li>
                  <li>Department Of Social Work</li>
                  <li>Department Of Sociology</li>
                  <li>Department Of Teacher Training & Non-Formal Education</li>
                  <li>Department Of Tourism And Hospitality Management</li>
                  <li>University Polytechnic</li>
                  <li>Department Of Urdu</li>
                  <li>Department Of Planning</li>
                  <li>Department Of Law</li>
                  <li>Department Of Medical Sciences</li>
                  <li>Department Of Dental Sciences</li>
             </ul>

            </div>
            <a href="#">Students</a>
            <div class="sidebar-faculty">
              <button
                  class="faculty-toggle"
                  id="faculty-toggle"
                  type="button"
                  aria-controls="faculty-list"
                  aria-expanded="false"
              >
                  Faculty of Studies
              </button>
             <ul class="sidebar-sublist" id="faculty-list" hidden>
                  <li>Faculty of Architecture And Ekistics</li>
                  <li>Faculty of Engineering And Technology</li>
                  <li>Faculty of Education</li>
                  <li>Faculty of Law</li>
                  <li>Faculty of Dentistry</li>
                  <li>Faculty of Fine Arts</li>
                  <li>Faculty of Humanities And Languages</li>
                  <li>Faculty of Management Studies</li>
                  <li>Faculty of Sciences</li>
                  <li>Faculty of Social Sciences</li>
                  <li>Faculty of Life Sciences</li>
             </ul>
            </div>


            <a href="#">Admissions</a>
            <a href="#">Courses Categories</a>
            <a href="#">Reports</a>
            <a href="#">Settings</a>
        </aside>

        <script>
            const menuButton = document.getElementById('menu-btn');// Get the menu button element
            const sidebar = document.getElementById('sidebar');//Get the sidebar element
            // Function to toggle the visibility of a sidebar list
            const toggleSidebarList = (toggleId, listId) => {
                const toggle = document.getElementById(toggleId);
                const list = document.getElementById(listId);

                toggle.addEventListener('click', () => {
                    const isOpen = !list.hidden;
                    list.hidden = isOpen;
                    toggle.setAttribute('aria-expanded', String(!isOpen));
                });
            };

            // Menu button toggle functionality
            menuButton.addEventListener('click', () => {
                const isOpen = !sidebar.hidden;
                sidebar.hidden = isOpen;
                menuButton.setAttribute('aria-expanded', String(!isOpen));
                menuButton.setAttribute('aria-label', isOpen ? 'Open menu' : 'Close menu');
            });
            // Call the toggleSidebarList function for both department and faculty lists
            toggleSidebarList('department-toggle', 'department-list');
            toggleSidebarList('faculty-toggle', 'faculty-list');
        </script>
 </x-layout>
