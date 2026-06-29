<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin sinh viên</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #1a1a1a;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .page {
            max-width: 860px;
            margin: 0 auto;
        }

        /* ── Header banner ── */
        .header-banner {
            background: #e8f0fe;
            border: 1px solid #c5d7fb;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #3b7ff5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 600;
            color: #fff;
            flex-shrink: 0;
            letter-spacing: 1px;
        }

        .header-info h1 {
            font-size: 22px;
            font-weight: 600;
            color: #1a3a8f;
            margin-bottom: 4px;
        }

        .header-info .mssv {
            font-size: 14px;
            color: #3b5bdb;
        }

        .badge {
            display: inline-block;
            background: #3b7ff5;
            color: #fff;
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            margin-top: 10px;
        }

        /* ── Grid layout ── */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        /* ── Card ── */
        .card {
            background: #ffffff;
            border: 1px solid #e4e8f0;
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
        }

        .card h2 {
            font-size: 12px;
            font-weight: 600;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .card h2 svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
        }

        /* ── Info rows ── */
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 0;
            border-bottom: 1px solid #f0f2f5;
        }

        .info-row:last-child { border-bottom: none; }

        .info-label {
            font-size: 13px;
            color: #666;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-value {
            font-size: 13px;
            color: #1a1a1a;
            font-weight: 500;
            text-align: right;
        }

        /* ── GPA box ── */
        .gpa-box {
            text-align: center;
            padding: 0.5rem 0 1rem;
        }

        .gpa-number {
            font-size: 44px;
            font-weight: 700;
            color: #3b7ff5;
            line-height: 1;
        }

        .gpa-label {
            font-size: 13px;
            color: #999;
            margin-top: 6px;
        }

        .gpa-bar-wrap {
            margin-top: 14px;
            background: #f0f2f5;
            border-radius: 6px;
            height: 8px;
            overflow: hidden;
        }

        .gpa-bar {
            background: linear-gradient(90deg, #3b7ff5, #6fa3f8);
            height: 100%;
            border-radius: 6px;
            /* width = GPA / 4.0 * 100% — chỉnh theo GPA thực tế */
            width: 88%;
            transition: width 0.6s ease;
        }

        /* ── Subject tags ── */
        .subjects-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 4px;
        }

        .subject-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f5f7fa;
            border: 1px solid #e4e8f0;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 13px;
            color: #333;
        }

        .subject-tag .grade {
            font-size: 11px;
            color: #3b7ff5;
            font-weight: 600;
            background: #e8f0fe;
            border-radius: 4px;
            padding: 1px 6px;
        }

        /* ── Responsive ── */
        @media (max-width: 480px) {
            .header-banner { flex-direction: column; text-align: center; }
            .header-info .badge { display: block; text-align: center; }
        }
    </style>
</head>
<body>
<div class="page">

    {{-- ─── Header ─── --}}
    <div class="header-banner">
        {{-- Hiển thị 2-3 chữ cái đầu tên sinh viên --}}
        <div class="avatar">ĐK</div>
        <div class="header-info">
            <h1>Tạ Nguyễn Đăng Khoa</h1>
            <div class="mssv">MSSV: 0306241457</div>
            <span class="badge">Đang học</span>
        </div>
    </div>

    {{-- ─── Row 1: Thông tin học tập + Thông tin cá nhân ─── --}}
    <div class="grid">

        <div class="card">
            <h2>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5"/>
                </svg>
                Thông tin học tập
            </h2>

            <div class="info-row">
                <span class="info-label">🏫 Lớp</span>
                <span class="info-value">CNTT-24WebD</span>
            </div>
            <div class="info-row">
                <span class="info-label">📚 Ngành</span>
                <span class="info-value">Công nghệ thông tin</span>
            </div>
            <div class="info-row">
                <span class="info-label">📅 Khóa học</span>
                <span class="info-value">2024 – 2027</span>
            </div>
            <div class="info-row">
                <span class="info-label">🏆 Xếp loại</span>
                <span class="info-value">Giỏi</span>
            </div>
        </div>

        <div class="card">
            <h2>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                </svg>
                Thông tin cá nhân
            </h2>

            <div class="info-row">
                <span class="info-label">✉️ Email</span>
                <span class="info-value">0306241457@caothang.edu.vn</span>
            </div>
            <div class="info-row">
                <span class="info-label">📞 Điện thoại</span>
                <span class="info-value">0397633627</span>
            </div>
            <div class="info-row">
                <span class="info-label">📍 Địa chỉ</span>
                <span class="info-value">Quận 9, TP.HCM</span>
            </div>
        </div>

    </div>

    {{-- ─── Row 2: GPA + Môn học ─── --}}
    <div class="grid">

        <div class="card">
            <h2>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
                </svg>
                Điểm GPA
            </h2>
            <div class="gpa-box">
                {{-- Thay 3.52 bằng biến Blade: {{ $student->gpa }} --}}
                <div class="gpa-number">3.52</div>
                <div class="gpa-label">/ 4.00 thang điểm</div>
                <div class="gpa-bar-wrap">
                    {{-- width = gpa / 4.0 * 100 --}}
                    <div class="gpa-bar" style="width: {{ (3.52 / 4.0) * 100 }}%"></div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                </svg>
                Môn học đã học
            </h2>
            <div class="subjects-wrap">
                {{--
                    Nếu dùng dữ liệu động từ controller:
                    @foreach($student->subjects as $subject)
                        <span class="subject-tag">{{ $subject->name }} <span class="grade">{{ $subject->grade }}</span></span>
                    @endforeach
                --}}
                <span class="subject-tag">Lập trình web <span class="grade">A</span></span>
                <span class="subject-tag">Cơ sở dữ liệu <span class="grade">A+</span></span>
                <span class="subject-tag">Mạng máy tính <span class="grade">B+</span></span>
                <span class="subject-tag">CNPM <span class="grade">A</span></span>
                <span class="subject-tag">Cấu trúc dữ liệu <span class="grade">B+</span></span>
                <span class="subject-tag">Hệ điều hành <span class="grade">A</span></span>
            </div>
        </div>

    </div>
</div>
</body>
</html>