<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Frames Layout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        
        /* ========== FRAME 1: NAME AND ADDRESS ========== */
        #frame1 {
            background: #f5f5f5; /* UBAH BACKGROUND BODY FRAME 1 */
            padding: 0px 0;
        }
        #frame1 .frame {
            background: #FE8637; /* UBAH BACKGROUND CARD FRAME 1 */
            border-radius: 5px;
            padding: 0;
            height: 250px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        #frame1 .frame-header {
            background: #FE8637; /* UBAH WARNA HEADER FRAME 1 */
            color: black; /* UBAH WARNA TEXT HEADER FRAME 1 */
            padding: 20px;
            font-weight: bold;
            font-size: 40px;
            display: flex;
            align-items: center;
            padding-bottom: 0;
        }
        #frame1 .frame-content {
            padding: 25px;
            min-height: 200px;
        }
        #frame1 h3 {
            color: #000000ff; /* UBAH WARNA NAMA FRAME 1 */
            font-size: 30px;
            padding-right: 50px;
        }
        #frame1 .info-item {
            display: flex;
            align-items: start;
            margin-bottom: 0px;
        }

        /* ========== FRAME 2: QUALIFICATIONS ========== */
        #frame2 {
            background: #f5f5f5; /* UBAH BACKGROUND BODY FRAME 2 */
        }
        #frame2 .frame {
            background: #FFD9CE; /* UBAH BACKGROUND CARD FRAME 2 */
            border-radius: 5px;
            padding: 0;
            height: 450px;
            margin-top: -10px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        #frame2 .frame-header {
            background: #FFD9CE; /* UBAH WARNA HEADER FRAME 2 */
            color: black; /* UBAH WARNA TEXT HEADER FRAME 2 */
            padding: 20px;
            font-weight: bold;
            font-size: 40px;
            display: flex;
            align-items: center;
            padding-bottom: 0;
        }
        #frame2 .frame-content {
            padding: 25px;
            min-height: 250px;
        }
        #frame2 h5 {
            color: #000000ff; /* UBAH WARNA JUDUL FRAME 2 */
            font-size: 25px;
        }
        #frame2 .qualifications-list {
            list-style: disc; /* UBAH STYLE BULLET (disc, circle, square) */
            padding-left: 20px;
            margin-left: 15px;
        }
        #frame2 .qualifications-list li {
            padding: 0 5px;
            font-size: 25px;
            margin-bottom: 8px;
            border-radius: 8px;
        }
        #frame2 .qualifications-list li::marker {
            color: #000000ff; /* UBAH WARNA BULLET FRAME 2 */
        }

        /* ========== FRAME 3: FAVORITE LINKS ========== */
        #frame3 {
            background: #f5f5f5; /* UBAH BACKGROUND BODY FRAME 3 */
        }
        #frame3 .frame {
            background: #FFD9CE; /* UBAH BACKGROUND CARD FRAME 3 */
            border-radius: 5px;
            padding: 0;
            height: 450px;
            margin-top: -10px;
            overflow: hidden;
        }
        #frame3 .frame-header {
            background: #FFD9CE; /* UBAH WARNA HEADER FRAME 3 */
            color: black; /* UBAH WARNA TEXT HEADER FRAME 3 */
            padding: 20px;
            font-weight: bold;
            font-size: 40px;
            display: flex;
            align-items: center;
            padding-bottom: 0;
        }
        #frame3 .frame-content {
            padding: 25px;
            min-height: 250px;
        }
        #frame3 h5 {
            font-size: 25px;
            color: #000000ff; /* UBAH WARNA JUDUL FRAME 3 */
        }
        #frame3 .link-item {
            display: flex;
            align-items: center;
            font-size: 25px;
            padding: 12px;
            margin-bottom: 0px;
            border-radius: 8px;
            text-decoration: none;
            color: #333; /* UBAH WARNA TEXT LINK FRAME 3 */
            padding-bottom: 0;
        }
        #frame3 .link-icon {
            list-style: disc; /* UBAH STYLE BULLET (disc, circle, square) */
            padding-left: 20px;
            margin-left: 15px;
        }

        /* ========== FRAME 4: SCROLLING MESSAGE ========== */
        #frame4 {
            background: #f5f5f5; /* UBAH BACKGROUND BODY FRAME 4 */
        }
        #frame4 .frame {
            background: #FFEDE8; /* UBAH BACKGROUND CARD FRAME 4 */
            border-radius: 15px;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }
        #frame4 .frame-header {
            background: #FFEDE8; /* UBAH WARNA HEADER FRAME 4 */
            color: black; /* UBAH WARNA TEXT HEADER FRAME 4 */
            padding: 20px;
            font-weight: bold;
            font-size: 40px;
            font-size: 1.7rem;
            display: flex;
            align-items: center;
            padding-bottom: 0;
        }
        #frame4 .frame-content {
            padding: 25px;
            min-height: 250px;
        }
        #frame4 h5 {
            color: #000000ff; /* UBAH WARNA JUDUL FRAME 4 */
            font-size: 25px;
        }
        #frame4 .scrolling-container {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); /* UBAH GRADIENT CONTAINER FRAME 4 */
            padding: 15px;
            border-radius: 10px;
            overflow: hidden;
        }
        #frame4 .scrolling-text {
            display: inline-block;
            padding-left: 100%;
            animation: scroll-left 20s linear infinite;
            font-weight: 600;
            color: #333; /* UBAH WARNA TEXT FRAME 4 */
        }
        @keyframes scroll-left {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        /* ========== FRAME 5: BLINKING REMINDERS ========== */
        #frame5 {
            background: #f5f5f5; /* UBAH BACKGROUND BODY FRAME 5 */
        }
        #frame5 .frame {
            background: #FFEDE8; /* UBAH BACKGROUND CARD FRAME 5 */
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); /* UBAH SHADOW FRAME 5 */
            padding: 0;
            height: 100%;
            overflow: hidden;
        }
        #frame5 .frame-header {
            background: #FFEDE8; /* UBAH WARNA HEADER FRAME 5 */
            color: black; /* UBAH WARNA TEXT HEADER FRAME 5 */
            padding: 20px;
            font-weight: bold;
            font-size: 40px;
            display: flex;
            align-items: center;
            padding-bottom: 0;
        }
        #frame5 .frame-content {
            padding: 25px;
            min-height: 250px;
        }
        #frame5 h5 {
            color: #000000ff; /* UBAH WARNA JUDUL FRAME 5 */
            font-size: 25px;
        }
        #frame5 .reminder-card {
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: blink 2s infinite;
            font-weight: 600;
        }
        #frame5 .reminder-danger {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); /* UBAH GRADIENT REMINDER 1 FRAME 5 */
            color: white; /* UBAH WARNA TEXT REMINDER 1 FRAME 5 */
        }
        #frame5 .reminder-warning {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); /* UBAH GRADIENT REMINDER 2 FRAME 5 */
            color: #333; /* UBAH WARNA TEXT REMINDER 2 FRAME 5 */
        }
        #frame5 .reminder-info {
            background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%); /* UBAH GRADIENT REMINDER 3 FRAME 5 */
            color: #333; /* UBAH WARNA TEXT REMINDER 3 FRAME 5 */
        }
        @keyframes blink {
            0%, 50%, 100% { opacity: 1; }
            25%, 75% { opacity: 0.7; }
        }

        /* ========== FRAME 6: IMAGE GALLERY ========== */
        #frame6 {
            background: #f5f5f5; /* UBAH BACKGROUND BODY FRAME 6 */
        }
        #frame6 .frame {
            background: #FFEDE8; /* UBAH BACKGROUND CARD FRAME 6 */
            border-radius: 15px;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }
        #frame6 .frame-header {
            background: #FFEDE8; /* UBAH WARNA HEADER FRAME 6 */
            color: black; /* UBAH WARNA TEXT HEADER FRAME 6 */
            padding: 20px;
            font-weight: bold;
            font-size: 40px;
            display: flex;
            align-items: center;
            padding-bottom: 0;
        }
        #frame6 .frame-content {
            padding: 25px;
            min-height: 250px;
        }
        #frame6 h5 {
            color: #000000ff; /* UBAH WARNA JUDUL FRAME 6 */
            font-size: 25px;
        }
        #frame6 .image-container {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2); /* UBAH SHADOW IMAGE FRAME 6 */
        }
        #frame6 .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        #frame6 .image-container:hover img {
            transform: scale(1.1);
        }

        /* ========== BODY GENERAL (untuk spacing dan layout) ========== */
        body {
            background: #f5f5f5;
            min-height: 100vh;
            padding: 30px 0;
        }
        .row-equal {
            display: flex;
            flex-wrap: wrap;
        }
        .row-equal > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }

        /* Styling tombol Next */
        .next-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 12px 24px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .next-btn:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

    </style>
</head>
<body>
    <div class="container-fluid px-4">
        <!-- FRAME 1: Name and Address -->
        <div class="row row-equal mb-4" id="frame1">
            <div class="col-12">
                <div class="frame">
                    <div class="frame-header">
                        First Frame: Name and address
                    </div>
                    <div class="frame-content">
                        <div class="d-flex align-items-center">
                            <div class="ms-4">
                                <h3 class="mb-3">Name: Ahmad Yani</h3>
                                <h3 class="mb-3">Address: Jakarta Barat</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FRAME 2 & 3 -->
        <div class="row row-equal mb-4">
            <div class="col-md-6 mb-4 mb-md-0" id="frame2">
                <div class="frame">
                    <div class="frame-header">
                        Second frame
                    </div>
                    <div class="frame-content">
                        <h5 class="mb-3">Bulleted list of qualifications</h5>
                        <ul class="qualifications-list">
                            <li><i class=""></i> Bachelor's Degree in Computer Science</li>
                            <li><i class=""></i> 5+ years experience in web development</li>
                            <li><i class=""></i> Proficient in HTML, CSS, JavaScript</li>
                            <li><i class=""></i> Experience with Bootstrap & Laravel</li>
                            <li><i class=""></i> Strong problem-solving skills</li>
                            <li><i class=""></i> Excellent team collaboration</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6" id="frame3">
                <div class="frame">
                    <div class="frame-header">
                        Third frame
                    </div>
                    <div class="frame-content">
                        <h5 class="mb-3">Links to favourite sites</h5>
                        <ul class="link-icon">
                            <li>
                                <a href="https://www.google.com" target="_blank" class="link-item">
                                    <span>Google</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.github.com" target="_blank" class="link-item">
                                    <span>GitHub</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://stackoverflow.com" target="_blank" class="link-item">
                                    <span>Stack Overflow</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://laravel.com" target="_blank" class="link-item">
                                    <span>Laravel</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://getbootstrap.com" target="_blank" class="link-item">
                                    <span>Bootstrap</span>
                                </a>
                            </li>
            </ul>
        </div>
    </div>
</div>

            </div>
        </div>

        <!-- FRAME 4, 5, & 6 -->
        <div class="row row-equal">
            <div class="col-md-4 mb-4 mb-md-0" id="frame4">
                <div class="frame">
                    <div class="frame-header">
                        Fourth frame
                    </div>
                    <div class="frame-content">
                        <h5 class="mb-3">Scrolling message</h5>
                        <div class="scrolling-container">
                            <div class="scrolling-text">
                                🌟 Welcome to my website! This is a scrolling message demonstrating Bootstrap frame layout. Thank you for visiting! 🎉
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0" id="frame5">
                <div class="frame">
                    <div class="frame-header">
                        Fifth frame
                    </div>
                    <div class="frame-content">
                        <h5 class="mb-3">Blinking reminders</h5>
                        <div class="reminder-card reminder-danger">
                            <i class=""></i>
                            <span>Important Reminder!</span>
                        </div>
                        <div class="reminder-card reminder-warning">
                            <i class=""></i>
                            <span>Don't forget to save your work</span>
                        </div>
                        <div class="reminder-card reminder-info">
                            <i class=""></i>
                            <span>Check your emails</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" id="frame6">
                <div class="frame">
                    <div class="frame-header">
                        Sixth frame
                    </div>
                    <div class="frame-content">
                        <h5 class="mb-3">Image Gallery</h5>
                        <div class="image-container">
                            <img src="img/husky.jpg" 
                                 alt="Sample Image" 
                                 class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Next --> 
     <div class="text-center mt-5"> 
        <a href="{{ url('p3') }}" class="next-btn"> 
            Next Page <i class="fas fa-arrow-right"></i> 
        </a> 
    </div> 

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>