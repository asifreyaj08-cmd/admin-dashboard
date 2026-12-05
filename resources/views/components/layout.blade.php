<!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green: #16a34a;
            --green-border: #4ade80;
            --ink: #0f1f3d;
            --muted: #64748b;
            --page-bg: #f1f5f9;
            --card-bg: #ffffff;
            --radius: 12px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
         body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--page-bg);
            color: var(--ink);
            min-height: 100vh;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 20px;
            background: var(--card-bg);
            border-bottom: 1px solid #e2e8f0;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .menu-btn {
            width: 40px;
            height: 34px;
            display: grid;
            place-items: center;
            background: #fff;
            border: 1px solid var(--green-border);
            border-radius: 8px;
            cursor: pointer;
            color: var(--ink);
        }
        .brand img {
         height: 40px; width: 400px;
        }
        .session {
            display: flex;
            align-items: flex-end;
            gap: 12px;
        }
         .session label {
            display: block;
            font-size: 9px;
            font-weight: 600;
            color: #02240b;
            margin-bottom: 4px;
        }
          .session select {
            appearance: none;
            width: 120px;
            padding: 7px 28px 7px 12px;
            font: 500 12px 'Inter', sans-serif;
            color: var(--ink);
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 10px center;
            border: 1px solid #00B050;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-update {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            font: 600 12px 'Inter', sans-serif;
            color: #fff;
            background: var(--green);
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }
       .btn-update:hover {
        background: #15803d;
       }
       /* Sidebar */
       .sidebar {
        position: fixed;
        top: 76px;
        left: 0;
        bottom: 0;
        width: 240px;
        padding: 24px 16px;
        background: #0A2340;
        border-right: 1px solid #e2e8f0;
        overflow-y: auto;
        z-index: 10;
       }
       .sidebar[hidden] {
        display: none;
       }
       .sidebar h2 {
        margin-bottom: 16px;
        font-size: 18px;
        color: #fff;
       }
       .sidebar a {
        display: block;
        padding: 10px 12px;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
       }
       .sidebar a:hover {
        background: #818693;
       }
       .sidebar-header {
        margin-bottom: 24px;

        display: flex;
        position: relative;
        border-bottom: 1px solid #515458;
        align-items: center;
       }

       .sidebar-logo {
         width: 55px;
         height: 55px;
         background-color: white;
         display: flex;
         align-items: center;
         justify-content: center;
         border-radius: none;
         margin-bottom: 10px;
          }
      .sidebar-logo img {
         width: 65px;
         height: 50px;
        object-fit: contain;
      }
         .sidebar-header p {
            margin-top: 0px;
            font-size: 12px;
            color: #fff;

         }

.sidebar-title {
    margin-left: 10px;
    position: relative;



}

.sidebar-title h2 {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 18px;
    color: #fff;
    display: inline;
    white-space: nowrap;

}

.sidebar-title p {
    font-size: 14px;
    color: #fff;
    margin-top: 0px;
    letter-spacing: 1px;
}
.sidebar-faculty {
    margin: 2px 0;
}
/* Faculty & Department toggle functionality */
.faculty-toggle {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    color: #fff;
    font: inherit;
    text-align: left;
    background: transparent;
    border: 0;
    border-radius: 6px;
    cursor: pointer;
}

.faculty-toggle::after {
    font-size: 18px;
    line-height: 1;
}

.faculty-toggle[aria-expanded="true"]::after {
    content: "▾";
}

.faculty-toggle:hover,
.faculty-toggle:focus-visible {
    background: #818693;
    outline: none;
}

.sidebar-sublist {
    list-style: none;
    padding: 0 0 4px 12px;
}

.sidebar-sublist li {
    padding: 7px 8px;
    color: #fff;
    font-size: 12px;
    line-height: 1.4;
    border-left: 2px solid #4ade80;
}

.sidebar-sublist li:hover {
    color: #fff;
    background: #1e3a5f;
}

     </style>
 </head>
 <body>
    <nav>
        <a href="/Dashboard" alt="Dashboard"></a>
    </nav>
    <main>
        {{ $slot }}
    </main>
 </body>
 </html>
