<?php
$clickedId = isset($_GET['id']) ? $_GET['id'] : '';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Next Page</title>
  <style>
    
    .content-div {
      display: none; /* all hidden by default */
      padding: 20px;
      margin: 10px;
      background: #ddd;
    }
    /* Add this CSS to fix the link underline color */
a {
    text-decoration-color: #3e4095 !important;
}

.social-links a {
    text-decoration: none !important;
}

.contact-item a {
    text-decoration-color: #3e4095 !important;
}

/* Ensure all links have the correct underline color */
a[style*="text-decoration: underline"] {
    text-decoration-color: #3e4095 !important;
}
  </style>
</head>
<body>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dr. Muhammad Asif Javed - Northern University</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a3a5f;
            --secondary-color: #2c5a8a;
            --accent-color: #d4af37;
            --light-bg: #f8f9fa;
            --dark-text: #333;
            --light-text: #fff;
            --border-color: #e0e0e0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--dark-text);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: var(--light-text);
            padding: 30px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .university-logo {
            display: flex;
            align-items: center;
        }
        
        .logo-placeholder {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 24px;
            font-weight: bold;
        }
        
        .university-info h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .university-info p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .profile-header {
            display: flex;
            padding: 40px;
            background: var(--light-bg);
            border-bottom: 1px solid var(--border-color);
        }
        
        .profile-image {
            width: 220px;
            height: 220px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-right: 40px;
        }
        
        .profile-basic-info {
            flex: 1;
        }
        
        .profile-basic-info h1 {
            font-size: 32px;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .pronouns {
            font-size: 16px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .position {
            font-size: 20px;
            color: var(--secondary-color);
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .contact-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            font-size: 15px;
        }
        
        .contact-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            color: var(--secondary-color);
        }
        
        .main-content {
            display: flex;
            padding: 0;
        }
        
        .sidebar {
            width: 30%;
            background: var(--light-bg);
            padding: 30px;
            border-right: 1px solid var(--border-color);
        }
        
        .content {
            width: 70%;
            padding: 30px 40px;
        }
        
        .section {
            margin-bottom: 40px;
        }
        
        h2 {
            color: var(--primary-color);
            font-size: 24px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--accent-color);
            font-weight: 600;
        }
        
        h3 {
            color: var(--secondary-color);
            font-size: 18px;
            margin: 25px 0 10px 0;
            font-weight: 600;
        }
        
        .info-item {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }
        
        .info-content {
            color: #333;
            padding-left: 15px;
        }
        
        .keywords {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        
        .keyword {
            background: #eef2f7;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            color: var(--secondary-color);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        
        th {
            background-color: var(--light-bg);
            color: var(--secondary-color);
            font-weight: 600;
            width: 25%;
        }
        
        tr:hover {
            background-color: #f5f9ff;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--secondary-color);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .advising-schedule {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            margin-top: 10px;
        }
        
        .day-schedule {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed var(--border-color);
        }
        
        .day-schedule:last-child {
            border-bottom: none;
        }
        
        footer {
            background: var(--primary-color);
            color: var(--light-text);
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }
        
        @media (max-width: 992px) {
            .profile-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            
            .profile-image {
                margin-right: 0;
                margin-bottom: 20px;
            }
            
            .main-content {
                flex-direction: column;
            }
            
            .sidebar, .content {
                width: 100%;
            }
            
            .contact-info {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            header {
                padding: 20px;
                flex-direction: column;
                text-align: center;
            }
            
            .university-logo {
                margin-bottom: 15px;
                justify-content: center;
            }
            
            .profile-header, .content {
                padding: 20px;
            }
            
            th, td {
                padding: 8px 10px;
                display: block;
                width: 100%;
            }
            
            th {
                background: none;
                padding-bottom: 5px;
                border-bottom: none;
            }
            
            tr {
                margin-bottom: 15px;
                display: block;
                border: 1px solid var(--border-color);
                border-radius: 5px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>




     <!-- <div  id="div5" class="  content-div">
        <div class="profile-header">
            <img src="assets/img/faculty/Mohsin Raza.webp" alt="Dr. Muhammad Asif Javed" class="profile-image">
            <div class="profile-basic-info">
                <h1>Dr. Mohsin Raza</h1>
                <div class="pronouns">(he/him)</div>
                <div class="position">Rector / Dean FAS / Dean FS</div>
                <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>asif.javed@math.uol.edu.pk</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>rana_asif.jiui@yahoo.com</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>03345372531</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>Ground floor Department of Mathematics, Stone ware Block</div>
                    </div>
                </div>
                
                <div class="social-links">
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-researchgate"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-google-scholar"></i></a>
                </div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="sidebar">
                <div class="section">
                    <h2>Quick Info</h2>
                    
                    <div class="info-item">
                        <div class="info-label">Department:</div>
                        <div class="info-content">Department of Physical Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Faculty:</div>
                        <div class="info-content">Faculty of Physical & Biological Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Position:</div>
                        <div class="info-content">Associate Professor & Chairperson</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Office Location:</div>
                        <div class="info-content">Ground floor, Department of Mathematics</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Student Advising:</div>
                        <div class="advising-schedule">
                            <div class="day-schedule">
                                <span>Monday - Friday</span>
                                <span>9:00 AM - 4:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>Research Keywords</h2>
                    <div class="keywords">
                        <span class="keyword">Blood Flow problems</span>
                        <span class="keyword">Polymer Processing</span>
                        <span class="keyword">Newtonian fluids</span>
                        <span class="keyword">Non-Newtonian fluids</span>
                        <span class="keyword">Fluid mechanics</span>
                        <span class="keyword">Heat transfer analysis</span>
                        <span class="keyword">Numerical Analysis</span>
                    </div>
                </div>
            </div>
            
            <div class="content">
                <div class="section">
                    <h2>Biography</h2>
                    <p>Dr. Muhammad Asif Javed is an Associate Professor and Chairperson of the Department of Mathematics at The University of Chenab, Gujrat. He has completed his M.Phil. and Ph.D. degrees from the International Islamic University, Islamabad, Pakistan in the field of Fluid Mechanics. He also received a fully funded indigenous scholarship from the Higher Education Commission (HEC) Pakistan during his Ph.D.</p>
                    
                    <p>He has 20 publications in HEC recognized journals with impact factors. His career started at the University of Lahore where he served as an Assistant Professor. His core areas of interest are fluid mechanics, polymer processing flows, heat transfer analysis, as well as blood flow problems. Along with his extensive experience in teaching mathematics courses, he also has vast experience in supervising research students at the M.Phil level.</p>
                </div>
                
                <div class="section">
                    <h2>Academic Appointments</h2>
                    <table>
                        <tr>
                            <th>Designation</th>
                            <th>Institution</th>
                            <th>Duration</th>
                        </tr>
                        <tr>
                            <td>Associate Professor & Chairperson</td>
                            <td>The University of Chenab, Gujrat, Pakistan</td>
                            <td>1st May 2022 - Present</td>
                        </tr>
                        <tr>
                            <td>Assistant Professor</td>
                            <td>The University of Lahore, Gujrat Campus, Pakistan</td>
                            <td>21 August 2017 - 30 April 2022</td>
                        </tr>
                        <tr>
                            <td>Visiting Lecturer</td>
                            <td>International Islamic University, Islamabad, Pakistan</td>
                            <td>February 2015 – June 2016</td>
                        </tr>
                        <tr>
                            <td>Lecturer</td>
                            <td>Fazaia Inter College, Jinnah Camp, Rawalpindi</td>
                            <td>January 2012 – April 2016</td>
                        </tr>
                        <tr>
                            <td>Subject Teacher</td>
                            <td>Fauji Foundation Model School, Faisalabad</td>
                            <td>January 2008 – May 2009</td>
                        </tr>
                    </table>
                </div>
                
                <div class="section">
                    <h2>Teaching & Research</h2>
                    
                    <h3>Teaching Interests</h3>
                    <p>Applied Mathematics courses of BS and M.Phil programs</p>
                    
                    <h3>Research Interests</h3>
                    <p>Fluid Mechanics, Numerical Analysis, Polymer Processing Flows, Heat Transfer Analysis, Blood Flow Problems</p>
                    
                    <h3>Fields of Research (FoR)</h3>
                    <p>Fluid Mechanics, Numerical Analysis</p>
                </div>
                
                <div class="section">
                    <h2>Education</h2>
                    <table>
                        <tr>
                            <th>Degree</th>
                            <th>Field</th>
                            <th>Institution</th>
                            <th>Year</th>
                        </tr>
                        <tr>
                            <td>Ph.D.</td>
                            <td>Fluid Mechanics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2017</td>
                        </tr>
                        <tr>
                            <td>M.Phil.</td>
                            <td>Mathematics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2012</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <footer>
            <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
        </footer>
    </div>
     <div  id="div6" class="  content-div">
        <div class="profile-header">
            <img src="assets/img/faculty/dummy.jpeg" alt="Dr. Muhammad Asif Javed" class="profile-image">
            <div class="profile-basic-info">
                <h1>Saad Jamil Sawar</h1>
                <div class="pronouns">(he/him)</div>
                <div class="position">Member</div>
                <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>asif.javed@math.uol.edu.pk</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>rana_asif.jiui@yahoo.com</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>03345372531</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>Ground floor Department of Mathematics, Stone ware Block</div>
                    </div>
                </div>
                
                <div class="social-links">
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-researchgate"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-google-scholar"></i></a>
                </div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="sidebar">
                <div class="section">
                    <h2>Quick Info</h2>
                    
                    <div class="info-item">
                        <div class="info-label">Department:</div>
                        <div class="info-content">Department of Physical Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Faculty:</div>
                        <div class="info-content">Faculty of Physical & Biological Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Position:</div>
                        <div class="info-content">Associate Professor & Chairperson</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Office Location:</div>
                        <div class="info-content">Ground floor, Department of Mathematics</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Student Advising:</div>
                        <div class="advising-schedule">
                            <div class="day-schedule">
                                <span>Monday - Friday</span>
                                <span>9:00 AM - 4:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>Research Keywords</h2>
                    <div class="keywords">
                        <span class="keyword">Blood Flow problems</span>
                        <span class="keyword">Polymer Processing</span>
                        <span class="keyword">Newtonian fluids</span>
                        <span class="keyword">Non-Newtonian fluids</span>
                        <span class="keyword">Fluid mechanics</span>
                        <span class="keyword">Heat transfer analysis</span>
                        <span class="keyword">Numerical Analysis</span>
                    </div>
                </div>
            </div>
            
            <div class="content">
                <div class="section">
                    <h2>Biography</h2>
                    <p>Dr. Muhammad Asif Javed is an Associate Professor and Chairperson of the Department of Mathematics at The University of Chenab, Gujrat. He has completed his M.Phil. and Ph.D. degrees from the International Islamic University, Islamabad, Pakistan in the field of Fluid Mechanics. He also received a fully funded indigenous scholarship from the Higher Education Commission (HEC) Pakistan during his Ph.D.</p>
                    
                    <p>He has 20 publications in HEC recognized journals with impact factors. His career started at the University of Lahore where he served as an Assistant Professor. His core areas of interest are fluid mechanics, polymer processing flows, heat transfer analysis, as well as blood flow problems. Along with his extensive experience in teaching mathematics courses, he also has vast experience in supervising research students at the M.Phil level.</p>
                </div>
                
                <div class="section">
                    <h2>Academic Appointments</h2>
                    <table>
                        <tr>
                            <th>Designation</th>
                            <th>Institution</th>
                            <th>Duration</th>
                        </tr>
                        <tr>
                            <td>Associate Professor & Chairperson</td>
                            <td>The University of Chenab, Gujrat, Pakistan</td>
                            <td>1st May 2022 - Present</td>
                        </tr>
                        <tr>
                            <td>Assistant Professor</td>
                            <td>The University of Lahore, Gujrat Campus, Pakistan</td>
                            <td>21 August 2017 - 30 April 2022</td>
                        </tr>
                        <tr>
                            <td>Visiting Lecturer</td>
                            <td>International Islamic University, Islamabad, Pakistan</td>
                            <td>February 2015 – June 2016</td>
                        </tr>
                        <tr>
                            <td>Lecturer</td>
                            <td>Fazaia Inter College, Jinnah Camp, Rawalpindi</td>
                            <td>January 2012 – April 2016</td>
                        </tr>
                        <tr>
                            <td>Subject Teacher</td>
                            <td>Fauji Foundation Model School, Faisalabad</td>
                            <td>January 2008 – May 2009</td>
                        </tr>
                    </table>
                </div>
                
                <div class="section">
                    <h2>Teaching & Research</h2>
                    
                    <h3>Teaching Interests</h3>
                    <p>Applied Mathematics courses of BS and M.Phil programs</p>
                    
                    <h3>Research Interests</h3>
                    <p>Fluid Mechanics, Numerical Analysis, Polymer Processing Flows, Heat Transfer Analysis, Blood Flow Problems</p>
                    
                    <h3>Fields of Research (FoR)</h3>
                    <p>Fluid Mechanics, Numerical Analysis</p>
                </div>
                
                <div class="section">
                    <h2>Education</h2>
                    <table>
                        <tr>
                            <th>Degree</th>
                            <th>Field</th>
                            <th>Institution</th>
                            <th>Year</th>
                        </tr>
                        <tr>
                            <td>Ph.D.</td>
                            <td>Fluid Mechanics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2017</td>
                        </tr>
                        <tr>
                            <td>M.Phil.</td>
                            <td>Mathematics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2012</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <footer>
            <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
        </footer>
    </div> -->
  <!-- <div id="div7" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.jpeg" alt="General Secretary" class="profile-image">
        <div class="profile-basic-info">
            <h1>Saad Jamil Sawar</h1>
            <div class="position">Member</div>
            
        </div>
    </div> -->

 <!-- <div id="div8" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/president.webp" alt="Member" class="profile-image">
        <div class="profile-basic-info">
            <h1>Ch. Iftikhar Ahmed Khan</h1>
            <div class="position">Member</div>
        </div>
    </div>
</div> -->

        
<div id="div10" class="content-div">
    
        
    <div class="profile-header">
        <img src="assets/img/faculty/Mohsin Raza.webp" alt="Dr. Mohsin Raza" class="profile-image">
        <div class="profile-basic-info">
           <h1 style="color: #3e4095;">Dr. Mohsin Raza</h1>
           <div class="position" style="color: #3e4095;">Rector / Dean FAS / Dean FS</div>

            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>mohsin@northern.edu.pk</div> <!-- Email not provided in CV -->
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-phone"></i> -->
                    <!-- Phone not provided in CV -->
                </div>
                <div class="contact-item">
                    <i class="fas fa-calendar-alt"></i>
                  <div class="hours">
  <div class="day">FRIDAY <span class="time">10:30 - 4:30PM</span></div>
  <div class="day">SUNDAY <span class="time">10:30 - 4:30PM</span></div>
</div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>

                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Rector / Dean FAS / Dean FS</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Experience:</div>
                    <div class="info-content">8.5 years</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Supervision:</div>
                    <div class="info-content">27 MPhil Students (2013–2024)</div>
                </div>

             

               
                <div class="info-item">
                    <div class="info-label">Nationality:</div>
                    <div class="info-content">Pakistani</div>
                </div>

               
            </div>
        </div>

        <!-- Main Content -->
        <div class="content">

            <!-- Education -->
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>B.S.</td>
                        <td>Mathematics</td>
                        <td>—</td> <!-- BS institution not listed in CV -->
                    </tr>
                    <tr>
                        <td>M.Phil.</td>
                        <td>Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>Mathematics (Fluid Mechanics)</td>
                        <td>International Islamic University, Islamabad</td>
                    </tr>
                </table>
            </div>

            <!-- Experience -->
            <div class="section">
                <h2>Experience</h2>
                <p>8.5 years of teaching and research experience in Mathematics and Applied Sciences.</p>
            </div>

            <!-- Research Interests -->
            <div class="section">
                <h2>Research Interests</h2>
                <p>
                    Newtonian & Non-Newtonian Fluids, Peristaltic Flows, Flows in Arteries,  
                    Flows in Porous Medium, Magnetohydrodynamic Flows, Unsteady Flows,  
                    Micropolar Fluids, Homotopy Analysis Method
                </p>
            </div>

            <!-- Supervision -->
            <div class="section">
                <h2>Supervision</h2>
                <p>27 MPhil Students supervised from 2013 to 2024.</p>
            </div>

            <!-- Honors & Awards -->
            <div class="section">
                <h2>Honors & Awards</h2>
                <p>—</p>
            </div>

            <!-- Memberships -->
            <div class="section">
                <h2>Memberships</h2>
                <p>Graduate Students, Post-doc students, Undergraduate students, Honors students</p>
            </div>

            <!-- Publications -->
            <div class="section">
                <h2>Publications</h2>
                <ol>
                    <li>Anti-bacterial applications for new thermal conductivity model in arteries with CNT suspended nanofluid, J. Mech. Med. Biol. (2016).</li>
                    <li>CNT suspended CuO+ H2O nanofluid and energy analysis for the peristaltic flow in a permeable channel, Alexandria Eng. J. (2015).</li>
                    <li>Copper oxide nanoparticles analysis with water as base fluid for peristaltic flow in permeable tube with heat transfer, Comput. Methods Programs Biomed. (2016).</li>
                    <li>Effects of different shapes of nanoparticles on peristaltic flow of MHD nanofluids in an asymmetric channel, J. Therm. Anal. Calorim.</li>
                    <li>Endoscopic Effects with Entropy Generation Analysis in Peristalsis, J. Appl. Fluid Mech. (2016).</li>
                    <li>Impulsion of induced magnetic field for Brownian motion of nanoparticles in peristalsis, Appl. Nanosci. (2016).</li>
                    <li>Influence of heat generation and heat flux on peristaltic flow with interacting nanoparticles, Eur. Phys. J. Plus (2014).</li>
                    <li>Influence of induced magnetic field and heat flux with CNT suspension for peristaltic flow, J. Magn. Magn. Mater. (2015).</li>
                    <li>Interaction of nanoparticles in peristaltic flow with induced magnetic field, Eur. Phys. J. Plus (2014).</li>
                    <li>Peristaltic flow with thermal conductivity of H2O+ Cu nanofluid and entropy generation, Results Phys. (2015).</li>
                    <li>Series solutions of non-Newtonian nanofluids with Reynolds’ and Vogel’s models via Homotopy Analysis Method, Math. Comput. Model. (2012).</li>
                    <li>Study of magnetic and heat transfer on the peristaltic transport of a fractional second grade fluid, Eng. Sci. Technol. Int. J. (2015).</li>
                    <li>Study of peristaltic flow of nanofluid with entropy generation in porous medium, J. Porous Media (2017).</li>
                    <li>Heat transfer enhancement by CNTs in peristaltic flow under induced magnetic field, J. Therm. Anal. Calorim. (2020).</li>
                    <li>Shape effects on peristaltic flow of MHD nanofluid containing Cu–H2O (Submitted).</li>
                    <li>MHD rheological study of visco-elastic non-Newtonian Jeffrey fluid model (Submitted).</li>
                    <li>MHD flow study of viscous fluid through a complex wavy curved surface (Accepted, 2021).</li>
                    <li>Double diffusive convection and Hall Effect in creeping flow of viscous nanofluid, Comput. Methods Biomech. Biomed. Eng. (2021).</li>
                </ol>
            </div>
        </div>
    </div>
    </div>


    <!-- <div id="div16" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/tashfeen.webp" alt="Tashfeen Ahmed" class="profile-image">
    <div class="profile-basic-info">
      <h1>Tashfeen Ahmed</h1>
      <div class="position">Junior Accounts Officer</div>
    </div>
  </div>
</div> -->

   <div id="div17" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Mohsin Raza.webp" alt="Dr. Mohsin Raza" class="profile-image">
        <div class="profile-basic-info">
           <h1 style="color: #3e4095;">Dr. Mohsin Raza</h1>
           <div class="position" style="color: #3e4095;">Rector / Dean FAS / Dean FS</div>

            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>mohsin@northern.edu.pk</div> <!-- Email not provided in CV -->
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-phone"></i>
                    <div>+92 321 5078183</div> Phone not provided in CV -->
                </div>
                <div class="contact-item">
                    <i class="fas fa-calendar-alt"></i>
                    <div>Available: FRIDAY 10:30 -4:30PM <br>
                                  SUNDAY 10:30-4:30PM</div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>

                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Rector / Dean FAS / Dean FS</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Experience:</div>
                    <div class="info-content">8.5 years</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Supervision:</div>
                    <div class="info-content">27 MPhil Students (2013–2024)</div>
                </div>

             

              
            </div>
        </div>

        <!-- Main Content -->
        <div class="content">

            <!-- Education -->
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>B.S.</td>
                        <td>Mathematics</td>
                        <td>—</td> <!-- BS institution not listed in CV -->
                    </tr>
                    <tr>
                        <td>M.Phil.</td>
                        <td>Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>Mathematics (Fluid Mechanics)</td>
                        <td>International Islamic University, Islamabad</td>
                    </tr>
                </table>
            </div>

            <!-- Experience -->
            <div class="section">
                <h2>Experience</h2>
                <p>8.5 years of teaching and research experience in Mathematics and Applied Sciences.</p>
            </div>

            <!-- Research Interests -->
            <div class="section">
                <h2>Research Interests</h2>
                <p>
                    Newtonian & Non-Newtonian Fluids, Peristaltic Flows, Flows in Arteries,  
                    Flows in Porous Medium, Magnetohydrodynamic Flows, Unsteady Flows,  
                    Micropolar Fluids, Homotopy Analysis Method
                </p>
            </div>

            <!-- Supervision -->
            <div class="section">
                <h2>Supervision</h2>
                <p>27 MPhil Students supervised from 2013 to 2024.</p>
            </div>

            <!-- Honors & Awards -->
            <div class="section">
                <h2>Honors & Awards</h2>
                <p>—</p>
            </div>

            <!-- Memberships -->
            <div class="section">
                <h2>Memberships</h2>
                <p>Graduate Students, Post-doc students, Undergraduate students, Honors students</p>
            </div>

            <!-- Publications -->
            <div class="section">
                <h2>Publications</h2>
                <ol>
                    <li>Anti-bacterial applications for new thermal conductivity model in arteries with CNT suspended nanofluid, J. Mech. Med. Biol. (2016).</li>
                    <li>CNT suspended CuO+ H2O nanofluid and energy analysis for the peristaltic flow in a permeable channel, Alexandria Eng. J. (2015).</li>
                    <li>Copper oxide nanoparticles analysis with water as base fluid for peristaltic flow in permeable tube with heat transfer, Comput. Methods Programs Biomed. (2016).</li>
                    <li>Effects of different shapes of nanoparticles on peristaltic flow of MHD nanofluids in an asymmetric channel, J. Therm. Anal. Calorim.</li>
                    <li>Endoscopic Effects with Entropy Generation Analysis in Peristalsis, J. Appl. Fluid Mech. (2016).</li>
                    <li>Impulsion of induced magnetic field for Brownian motion of nanoparticles in peristalsis, Appl. Nanosci. (2016).</li>
                    <li>Influence of heat generation and heat flux on peristaltic flow with interacting nanoparticles, Eur. Phys. J. Plus (2014).</li>
                    <li>Influence of induced magnetic field and heat flux with CNT suspension for peristaltic flow, J. Magn. Magn. Mater. (2015).</li>
                    <li>Interaction of nanoparticles in peristaltic flow with induced magnetic field, Eur. Phys. J. Plus (2014).</li>
                    <li>Peristaltic flow with thermal conductivity of H2O+ Cu nanofluid and entropy generation, Results Phys. (2015).</li>
                    <li>Series solutions of non-Newtonian nanofluids with Reynolds’ and Vogel’s models via Homotopy Analysis Method, Math. Comput. Model. (2012).</li>
                    <li>Study of magnetic and heat transfer on the peristaltic transport of a fractional second grade fluid, Eng. Sci. Technol. Int. J. (2015).</li>
                    <li>Study of peristaltic flow of nanofluid with entropy generation in porous medium, J. Porous Media (2017).</li>
                    <li>Heat transfer enhancement by CNTs in peristaltic flow under induced magnetic field, J. Therm. Anal. Calorim. (2020).</li>
                    <li>Shape effects on peristaltic flow of MHD nanofluid containing Cu–H2O (Submitted).</li>
                    <li>MHD rheological study of visco-elastic non-Newtonian Jeffrey fluid model (Submitted).</li>
                    <li>MHD flow study of viscous fluid through a complex wavy curved surface (Accepted, 2021).</li>
                    <li>Double diffusive convection and Hall Effect in creeping flow of viscous nanofluid, Comput. Methods Biomech. Biomed. Eng. (2021).</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div id="div18" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dr. M Naeemullah.webp" alt="Prof. Dr. Muhammad Naeemullah Bajwa" class="profile-image">
        <div class="profile-basic-info">
          <h1 style="color: #3e4095;">Prof. Dr. Muhammad Naeemullah Bajwa</h1>
           <div class="position" style="color: #3e4095;">Dean FASS / Professor (Education)</div>
            <p>Department of Education</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Dean FASS / Professor (Education)</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email:</div>
                    <div class="info-content">naeemullah@northern.edu.pk</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Phone:</div> -->
                    <!-- <div class="info-content">+92 333 5103657</div> -->
                </div>
                <div class="info-item">
                    <div class="info-label">Specialization:</div>
                    <div class="info-content">Educational Research, Teacher Education</div>
                </div>
                <div class="info-item">
                    <div class="info-label">HEC Status:</div>
                    <div class="info-content">HEC Approved Supervisor</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>UIER, University of Arid Agriculture, Rawalpindi</td>
                        <td>2007</td>
                    </tr>
                    <tr>
                        <td>M.A. (English)</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1993</td>
                    </tr>
                    <tr>
                        <td>B.Ed.</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1986</td>
                    </tr>
                    <tr>
                        <td>B.Sc.</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1982</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Dean FASS - Northern University, Nowshera (August 2025 - Present)</li>
                    <li>Professor/HOD - Northern University, Nowshera (March 2024 - Present)</li>
                    <li>Associate Professor/HOD - Northern University, Nowshera (February 2020 - February 2024)</li>
                    <li>Director/Professor - SOUL Institute, Riphah International University (April 2014 - January 2020)</li>
                    <li>Additional Registrar/Assistant Professor - Federal Urdu University (April 2013 - April 2014)</li>
                    <li>Associate Professor - Northern University (January 2012 - March 2013)</li>
                    <li>Associate Professor - F.J. College of Education (March 2011 - January 2012)</li>
                    <li>Assistant Professor - National Institute of Science & Technical Education (October 2009 - March 2011)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Supervised 14 M.Phil and 9 Ph.D. research scholars</li>
                    <li>Published 45+ research papers in national and international journals</li>
                    <li>Author of 2 books on education</li>
                    <li>Ph.D. Thesis: "Comparative Study of Curricula, Teaching Methodology and Examination System of GCE (A-level) and F.Sc. Level in Basic Sciences"</li>
                    <li>Presented papers in national conferences and seminars</li>
                    <li>Recipient of awards and appreciation certificates from HEC and Ministry of Education</li>
                    <li>Participated in numerous faculty development programs and workshops</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<div id="div19" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Dr Shoaib Munawar.webp" alt="Dr. Shoaib Munawar" class="profile-image">
    <div class="profile-basic-info">
    <h1 style="color: #3e4095;">Dr. Shoaib Munawar</h1>
      <div class="position" style="color: #3e4095;">Dean FEIT</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Dean FEIT</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

        <div class="info-item">
          <!-- <div class="info-label">Contact:</div>
          <div class="info-content">03018080745</div> -->
        </div>

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D.</td>
            <td>Electrical and Computer Engineering</td>
            <td>International Islamic University, Islamabad (IIUI)</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Electrical Engineering</td>
            <td>University of Engineering and Technology (UET)</td>
          </tr>
          <tr>
            <td>BS</td>
            <td>Electrical Engineering</td>
            <td>University of WAH</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>


 <div id="div20" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Tahir Ali Shah.webp" alt="Dr. Syed Tahir Ali Shah" class="profile-image">
    <div class="profile-basic-info">
    <h1 style="color: #3e4095;">Dr. Syed Tahir Ali Shah</h1>
      <div class="position" style="color: #3e4095;">Registrar</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Registrar</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

        <div class="info-item">
          <!-- <div class="info-label">Contact:</div>
          <div class="info-content">03339100714</div> -->
        </div>

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D.</td>
            <td>Urdu</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>M.Phil.</td>
            <td>Urdu</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MA</td>
            <td>Urdu</td>
            <td>University of Peshawar</td>
          </tr>
          <tr>
            <td>BA</td>
            <td>Urdu</td>
            <td>University of Peshawar</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

<div id="div21" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/IhsanSb.webp" alt="Muhammad Ihsan" class="profile-image">
    <div class="profile-basic-info">
      <h1 style="color: #3e4095;">Muhammad Ihsan</h1>
      <div class="position" style="color: #3e4095;">Additional Registrar</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Additional Registrar</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

        <div class="info-item">
          <!-- <div class="info-label">Contact:</div>
          <div class="info-content">0345-5202384</div> -->
        </div>

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>MS</td>
            <td>Management Science</td>
            <td>Abasyn University, Islamabad</td>
          </tr>
          <tr>
            <td>MBA</td>
            <td>Marketing</td>
            <td>NUML University, Islamabad</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

   <div id="div22" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Khurram Shahzad2.webp" alt="Khurram Shahzad" class="profile-image">
    <div class="profile-basic-info">
      <h1 style="color: #3e4095;">Khurram Shahzad</h1>
      <div class="position" style="color: #3e4095;">Deputy Registrar - Administration</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Deputy Registrar - Administration</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D. (In Progress)</td>
            <td>Management Science</td>
            <td>Qurtuba University</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MBA</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>BBA</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

<div id="div23" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Abid Jamil2.webp" alt="Abid Jamil" class="profile-image">
    <div class="profile-basic-info">
      <h1 style="color: #3e4095;">Abid Jamil</h1>
      <div class="position" style="color: #3e4095;">Deputy Registrar – Admissions</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Deputy Registrar – Admissions</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

        <div class="info-item">
          <!-- <div class="info-label">Contact:</div>
          <div class="info-content">+92 321 5383873</div> -->
        </div>

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D. (In Progress)</td>
            <td>Education</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>M.Sc.</td>
            <td>Economics and Finance</td>
            <td>International Islamic University, Islamabad (IIUI)</td>
          </tr>
          <tr>
            <td>M.Sc.</td>
            <td>Human Resource Management</td>
            <td>Virtual University (VU)</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

 <div id="div24" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Shandana.webp" alt="Shandana Mehwish" class="profile-image">
    <div class="profile-basic-info">
      <h1>Shandana Mehwish</h1>
      <div class="position">Admission Officer</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Admission Officer</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>
      </div>
    </div>
  </div>
</div>
    <div id="div25" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Muhammad Uzair2.webp" alt="Muhammad Uzair" class="profile-image">
    <div class="profile-basic-info">
      <h1>Muhammad Uzair</h1>
      <div class="position">Admission Officer</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Admission Officer</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>
      </div>
    </div>
  </div>
</div>

 <div id="div26" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/sanaullahsir.webp" alt="Sana Ullah" class="profile-image">
    <div class="profile-basic-info">
      <h1>Sana Ullah</h1>
      <div class="position">Office Assistant</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Office Assistant</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

        <div class="info-item">
          <div class="info-label">Contact:</div>
          <div class="info-content">-</div>
        </div>

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday - Friday</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>BS</td>
            <td>Computer Science</td>
            <td>Abbottabad University of Science and Technology</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

     <div  id="div27" class="  content-div">
        <div class="profile-header">
            <img src="assets/img/faculty/dummy.webp" alt="Dr. Muhammad Asif Javed" class="profile-image">
            <div class="profile-basic-info">
                <h1>Dr Junaid Ali Khattak   </h1>
                <div class="pronouns">(he/him)</div>
                <div class="position"></div>
                <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>asif.javed@math.uol.edu.pk</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>rana_asif.jiui@yahoo.com</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>03345372531</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>Ground floor Department of Mathematics, Stone ware Block</div>
                    </div>
                </div>
                
                <div class="social-links">
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-researchgate"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-google-scholar"></i></a>
                </div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="sidebar">
                <div class="section">
                    <h2>Quick Info</h2>
                    
                    <div class="info-item">
                        <div class="info-label">Department:</div>
                        <div class="info-content">Department of Physical Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Faculty:</div>
                        <div class="info-content">Faculty of Physical & Biological Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Position:</div>
                        <div class="info-content">Associate Professor & Chairperson</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Office Location:</div>
                        <div class="info-content">Ground floor, Department of Mathematics</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Student Advising:</div>
                        <div class="advising-schedule">
                            <div class="day-schedule">
                                <span>Monday - Friday</span>
                                <span>9:00 AM - 4:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>Research Keywords</h2>
                    <div class="keywords">
                        <span class="keyword">Blood Flow problems</span>
                        <span class="keyword">Polymer Processing</span>
                        <span class="keyword">Newtonian fluids</span>
                        <span class="keyword">Non-Newtonian fluids</span>
                        <span class="keyword">Fluid mechanics</span>
                        <span class="keyword">Heat transfer analysis</span>
                        <span class="keyword">Numerical Analysis</span>
                    </div>
                </div>
            </div>
            
            <div class="content">
                <div class="section">
                    <h2>Biography</h2>
                    <p>Dr. Muhammad Asif Javed is an Associate Professor and Chairperson of the Department of Mathematics at The University of Chenab, Gujrat. He has completed his M.Phil. and Ph.D. degrees from the International Islamic University, Islamabad, Pakistan in the field of Fluid Mechanics. He also received a fully funded indigenous scholarship from the Higher Education Commission (HEC) Pakistan during his Ph.D.</p>
                    
                    <p>He has 20 publications in HEC recognized journals with impact factors. His career started at the University of Lahore where he served as an Assistant Professor. His core areas of interest are fluid mechanics, polymer processing flows, heat transfer analysis, as well as blood flow problems. Along with his extensive experience in teaching mathematics courses, he also has vast experience in supervising research students at the M.Phil level.</p>
                </div>
                
                <div class="section">
                    <h2>Academic Appointments</h2>
                    <table>
                        <tr>
                            <th>Designation</th>
                            <th>Institution</th>
                            <th>Duration</th>
                        </tr>
                        <tr>
                            <td>Associate Professor & Chairperson</td>
                            <td>The University of Chenab, Gujrat, Pakistan</td>
                            <td>1st May 2022 - Present</td>
                        </tr>
                        <tr>
                            <td>Assistant Professor</td>
                            <td>The University of Lahore, Gujrat Campus, Pakistan</td>
                            <td>21 August 2017 - 30 April 2022</td>
                        </tr>
                        <tr>
                            <td>Visiting Lecturer</td>
                            <td>International Islamic University, Islamabad, Pakistan</td>
                            <td>February 2015 – June 2016</td>
                        </tr>
                        <tr>
                            <td>Lecturer</td>
                            <td>Fazaia Inter College, Jinnah Camp, Rawalpindi</td>
                            <td>January 2012 – April 2016</td>
                        </tr>
                        <tr>
                            <td>Subject Teacher</td>
                            <td>Fauji Foundation Model School, Faisalabad</td>
                            <td>January 2008 – May 2009</td>
                        </tr>
                    </table>
                </div>
                
                <div class="section">
                    <h2>Teaching & Research</h2>
                    
                    <h3>Teaching Interests</h3>
                    <p>Applied Mathematics courses of BS and M.Phil programs</p>
                    
                    <h3>Research Interests</h3>
                    <p>Fluid Mechanics, Numerical Analysis, Polymer Processing Flows, Heat Transfer Analysis, Blood Flow Problems</p>
                    
                    <h3>Fields of Research (FoR)</h3>
                    <p>Fluid Mechanics, Numerical Analysis</p>
                </div>
                
                <div class="section">
                    <h2>Education</h2>
                    <table>
                        <tr>
                            <th>Degree</th>
                            <th>Field</th>
                            <th>Institution</th>
                            <th>Year</th>
                        </tr>
                        <tr>
                            <td>Ph.D.</td>
                            <td>Fluid Mechanics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2017</td>
                        </tr>
                        <tr>
                            <td>M.Phil.</td>
                            <td>Mathematics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2012</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <footer>
            <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
        </footer>
    </div>
 <div id="div28" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Shumaila Malik2.webp" alt="Dr. Shumaila Malik" class="profile-image">
    <div class="profile-basic-info">
      <h1>Dr. Shumaila Malik</h1>
      <div class="position">Controller of Examinations</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Controller of Examinations</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>


        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday - Friday</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D.</td>
            <td>Education</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>M.Phil.</td>
            <td>Education</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MBA</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

 <div id="div29" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Fuzail2.webp" alt="Fuzail ur Rehman" class="profile-image">
    <div class="profile-basic-info">
      <h1>Fuzail ur Rehman</h1>
      <div class="position">Deputy Controller of Examinations</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Deputy Controller of Examinations</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

       

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday - Friday</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>M.Phil. (In Progress)</td>
            <td>Education</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>M.Sc.</td>
            <td>Health and Physical Education</td>
            <td>Sarhad University</td>
          </tr>
          <tr>
            <td>B.Ed.</td>
            <td>Education</td>
            <td>Allama Iqbal Open University (AIOU)</td>
          </tr>
          <tr>
            <td>B.A.</td>
            <td>Arts</td>
            <td>University of the Punjab</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
<div id="div39" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Madam Mehak.webp" alt="Mehik Ikram" class="profile-image">
    <div class="profile-basic-info">
      <h1 style="color: #3e4095;">Mehik Ikram</h1>
      <div class="position" style="color: #3e4095;">HOD/Assistant Professor - Allied Health Department</div>
      <p>Department of Allied Health Sciences, Faculty of Health Sciences</p>
      
      <div class="contact-info">
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <div><a href="mailto:mehikikram3131@gmail.com" style="color: #3e4095; text-decoration: none;">mehikikram3131@gmail.com</a></div>
        </div>
        <div class="contact-item">
          <!-- <i class="fas fa-map-marker-alt"></i> -->
          <!-- <div>KPK Peshawar, Pakistan</div> -->
        </div>
      </div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2 style="color: #3e4095;">Quick Info</h2>
        
        <div class="info-item">
          <div class="info-label" style="color: #3e4095;">Position:</div>
          <div class="info-content">HOD/Assistant Professor</div>
        </div>
        
        <div class="info-item">
          <div class="info-label" style="color: #3e4095;">Department:</div>
          <div class="info-content">Allied Health Sciences</div>
        </div>
        
        <div class="info-item">
          <div class="info-label" style="color: #3e4095;">Faculty:</div>
          <div class="info-content">Faculty of Health Sciences</div>
        </div>
        
        <div class="info-item">
          <div class="info-label" style="color: #3e4095;">Office Location:</div>
          <div class="info-content">Northern University Peshawar</div>
        </div>
        
        <div class="info-item">
          <div class="info-label" style="color: #3e4095;">Student Advising:</div>
          <div class="advising-schedule">
            <div class="day-schedule">
              <span>Monday - Friday</span>
              <span>9:00 AM - 4:00 PM</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="section">
        <h2 style="color: #3e4095;">Research Keywords</h2>
        <div class="keywords">
          <span class="keyword">Molecular Biology</span>
          <span class="keyword">Genetics</span>
          <span class="keyword">Medical Laboratory Technology</span>
          <span class="keyword">Dyslipidemia</span>
          <span class="keyword">Diabetes Management</span>
          <span class="keyword">Malaria Diagnosis</span>
          <span class="keyword">Hematology</span>
        </div>
      </div>

      <div class="section">
        <h2 style="color: #3e4095;">Languages</h2>
        <div class="languages">
          <div class="language-item">
            <span class="language-name">English</span>
            <span class="language-proficiency">Fluent (Speak, Read, Write)</span>
          </div>
          <div class="language-item">
            <span class="language-name">Urdu</span>
            <span class="language-proficiency">Fluent (Speak, Read, Write)</span>
          </div>
          <div class="language-item">
            <span class="language-name">Pashto</span>
            <span class="language-proficiency">Fluent (Speak)</span>
          </div>
        </div>
      </div>
    </div>
    
    <div class="content">
      <div class="section">
        <h2 style="color: #3e4095;">Biography</h2>
        <p>She is HOD and Assistant Professor in the Allied Health Department at Northern University Peshawar. With extensive experience in medical laboratory technology and molecular biology, she brings both academic expertise and practical clinical knowledge to her teaching role.</p>
        
        <p>She holds an MPhil in Molecular Biology and Genetics from Khyber Medical University (2024) and a BS in Medical Laboratory Technology from the same institution. Her professional journey includes significant clinical experience at major healthcare facilities including Lady Reading Hospital and Hayatabad Medical Complex, as well as teaching experience at multiple educational institutions.</p>
        
        <p>As HOD of the Allied Health Department, she plays a crucial role in curriculum development, student mentoring, and advancing research in medical laboratory sciences.</p>
      </div>
      
      <div class="section">
        <h2 style="color: #3e4095;">Education</h2>
        <table>
          <tr>
            <th style="color: #3e4095;">Degree</th>
            <th style="color: #3e4095;">Field</th>
            <th style="color: #3e4095;">Institution</th>
            <th style="color: #3e4095;">Year</th>
          </tr>
          <tr>
            <td>M.Phil</td>
            <td>Molecular Biology and Genetics</td>
            <td>Khyber Medical University (KMU)</td>
            <td>2020-2023</td>
          </tr>
          <tr>
            <td>BS HONS</td>
            <td>Medical Laboratory Technology</td>
            <td>Khyber Medical University (KMU)</td>
            <td>2014-2018</td>
          </tr>
          <tr>
            <td>F.Sc</td>
            <td>Pre-Medical</td>
            <td>BISE Peshawar</td>
            <td>2014</td>
          </tr>
          <tr>
            <td>Matric</td>
            <td>Science</td>
            <td>BISE Mardan</td>
            <td>2012</td>
          </tr>
        </table>
      </div>
      
      <div class="section">
        <h2 style="color: #3e4095;">Professional Experience</h2>
        <div class="experience-item">
          <div class="exp-position">HOD/Assistant Professor</div>
          <div class="exp-institution">Northern University Peshawar</div>
          <div class="exp-duration">Current</div>
        </div>
        <div class="experience-item">
          <div class="exp-position">Lecturer</div>
          <div class="exp-institution">Premier Institute of Health and Management Sciences, Peshawar</div>
          <div class="exp-duration">November 2022 - October 2024</div>
        </div>
        <div class="experience-item">
          <div class="exp-position">Lecturer</div>
          <div class="exp-institution">Imperial Education System</div>
          <div class="exp-duration">July 2021 - August 2022</div>
        </div>
        <div class="experience-item">
          <div class="exp-position">Lab Technologist</div>
          <div class="exp-institution">New DOCTOR Medical Laboratory</div>
          <div class="exp-duration">January 2019 - December 2020</div>
        </div>
        <div class="experience-item">
          <div class="exp-position">Clinical Training</div>
          <div class="exp-institution">Hayatabad Medical Complex & Lady Reading Hospital</div>
          <div class="exp-duration">18 months program</div>
        </div>
      </div>
      
      <div class="section">
        <h2 style="color: #3e4095;">Research & Publications</h2>
        
        <div class="publication-item">
          <h3>Research Topics Supervised</h3>
          <ul>
            <li>Dyslipidemia among hypertensive patients in Lady Reading Hospital, Peshawar</li>
            <li>Prevalence and clinical management of diabetes in district Mardan</li>
            <li>Frequency of malaria infection among 1-12 years old children</li>
            <li>Frequency and clinical management of diabetic patients in Hayatabad Medical Complex</li>
            <li>A critical analysis of vitamin D and calcium in women during pregnancy</li>
            <li>Frequency of anemia among chronic heart failure patients</li>
            <li>Frequency of thyroid dysfunction and relationship with metabolic markers</li>
          </ul>
        </div>
        
        <div class="publication-item">
          <h3>Research Work</h3>
          <ul>
            <li>Prevalence of Bombay phenotype in O blood group donors in Peshawar Khyber Pakhtunkhwa</li>
            <li>Functional Annotation and Analysis of Genes associated with Uric Acid Excretion</li>
          </ul>
        </div>
      </div>
      
      <div class="section">
        <h2 style="color: #3e4095;">Technical Skills</h2>
        <div class="skills">
          <span class="skill">MS Office Suite</span>
          <span class="skill">Sigma Plot</span>
          <span class="skill">SPSS</span>
          <span class="skill">Origin</span>
          <span class="skill">Endnote</span>
          <span class="skill">Laboratory Techniques</span>
          <span class="skill">Molecular Biology Methods</span>
        </div>
      </div>
    </div>
  </div>
</div>

   <div id="div30" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Adnan Amin.webp" alt="Adnan Amin" class="profile-image">
    <div class="profile-basic-info">
      <h1>Adnan Amin</h1>
      <div class="position">Assistant Controller of Examinations</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Assistant Controller of Examinations</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

        <!-- <div class="info-item">
          <div class="info-label">Contact:</div>
          <div class="info-content">03345372531</div>
        </div> -->

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday - Friday</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>MS</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MBA</td>
            <td>Finance</td>
            <td>Hazara University, Mansehra</td>
          </tr>
          <tr>
            <td>BA</td>
            <td>Social Science</td>
            <td>University of Peshawar</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

    <div id="div31" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Iylaa.webp" alt="Ayla Usman" class="profile-image">
    <div class="profile-basic-info">
      <h1>Ayla Usman</h1>
      <div class="position">Office Trainee</div>
    </div>
  </div>
</div>

   <div id="div32" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Sadaqat-Iqbal2.webp" alt="Sadaqat Iqbal" class="profile-image">
    <div class="profile-basic-info">
      <h1>Sadaqat Iqbal</h1>
      <div class="position">Office Assistant</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>
        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Office Assistant</div>
        </div>
        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>MPhil</td>
            <td>Urdu</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MA</td>
            <td>Urdu</td>
            <td>Northern University</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>


 <div id="div33" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Mubsir Ahmad (Assistent Professor)2.webp" alt="Dr. Mubashir Ahmad" class="profile-image">
    <div class="profile-basic-info">
      <h1>Dr. Mubashir Ahmad</h1>
      <div class="position">Director QEC</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>
        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Director QEC</div>
        </div>
        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>PhD</td>
            <td>Business Administration</td>
            <td>SZABIST</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Management Science</td>
            <td>COMSATS Institute of IT</td>
          </tr>
          <tr>
            <td>MBA</td>
            <td>HRM</td>
            <td>IMS, University of Peshawar</td>
          </tr>
          <tr>
            <td>BSc</td>
            <td>Computer Science</td>
            <td>University of Peshawar</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

    <div id="div34" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/IhsanSb.webp" alt="Muhammad Ihsan" class="profile-image">
    <div class="profile-basic-info">
      <h1>Muhammad Ihsan</h1>
      <div class="position">Deputy Director QEC</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Deputy Director QEC</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

    

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>MS</td>
            <td>Management Science</td>
            <td>Abasyn University, Islamabad</td>
          </tr>
          <tr>
            <td>MBA</td>
            <td>Marketing</td>
            <td>NUML University, Islamabad</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
 <div id="div35" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Anees2.webp" alt="Anees Khan" class="profile-image">
    <div class="profile-basic-info">
      <h1>Anees Khan</h1>
      <div class="position">Assistant Director QEC</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>
        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Assistant Director QEC</div>
        </div>
        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>BS</td>
            <td>Computer Science</td>
            <td>Northern University</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

<div id="div36" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Usman yar (security).webp" alt="Usman Yar Khan" class="profile-image">
    <div class="profile-basic-info">
      <h1>Usman Yar Khan</h1>
      <div class="position">Office Assistant</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>
        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Office Assistant</div>
        </div>
        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>
      </div>
    </div>
  </div>
</div>

  <div id="div37" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/DrKhurramJ.webp" alt="Dr. Khurram Javid" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Khurram Javid</h1>
            <div class="pronouns">(he/him)</div>
            <div class="position">Director Advanced Studies & Research, Associate Professor & Head of Mathematics Department</div>
            <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>khurram@northern.edu.pk</div>
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-phone"></i> -->
                    <!-- <div>+92-3315127685</div> -->
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-map-marker-alt"></i> -->
                    <!-- <div>House # 314, Park Road, Sector-B Extension, Safari homes, Phase-8, Bahria Town, Rawalpindi</div> -->
                </div>
            </div>
            
            <div class="social-links">
                <a href="https://scholar.google.com/citations?hl=en&user=DDjOkDOAAAAJ" class="social-icon" target="_blank"><i class="fab fa-google-scholar"></i></a>
                <a href="https://www.researchgate.net/profile/Khurram-Javid-3" class="social-icon" target="_blank"><i class="fab fa-researchgate"></i></a>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Physical & Biological Sciences</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Director AS&R, Associate Professor & HOD</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">HEC Status:</div>
                    <div class="info-content">HEC Approved Supervisor</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Student Advising:</div>
                    <div class="advising-schedule">
                        <div class="day-schedule">
                            <span>Monday - Friday</span>
                            <span>9:00 AM - 4:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Fluid Mechanics</span>
                    <span class="keyword">Bio-fluid Dynamics</span>
                    <span class="keyword">Numerical Analysis</span>
                    <span class="keyword">Non-Newtonian Fluids</span>
                    <span class="keyword">Peristaltic Transport</span>
                    <span class="keyword">Heat Transfer</span>
                    <span class="keyword">Nanofluids</span>
                    <span class="keyword">Magnetohydrodynamics</span>
                </div>
            </div>

            <div class="section">
                <h2>Technical Skills</h2>
                <div class="skills">
                    <div class="skill-category">
                        <h4>Programming Languages</h4>
                        <p>FORTRAN, MATHEMATICA, MATLAB</p>
                    </div>
                    <div class="skill-category">
                        <h4>Applications & Tools</h4>
                        <p>Microsoft Office, Scientific Work Place 5.5</p>
                    </div>
                    <div class="skill-category">
                        <h4>Communication</h4>
                        <p>Fluent in English and Urdu</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>He is the Director of Advanced Studies & Research and Head of Mathematics Department at Northern University, Nowshera. He completed his Ph.D. in Applied Mathematics from International Islamic University, Islamabad with a perfect CGPA of 4.00/4.00.</p>
                
                <p>With excellent research potential and substantial background in fluid mechanics, bio-fluid dynamics, and numerical analysis, Dr. Javid has an impressive publication record with over 67 research articles in reputed international journals. He has successfully supervised 1 Ph.D. student and 38 M.S./M.Phil. students, with 7 M.Phil. and 2 Ph.D. students currently under his supervision.</p>
                
                <p>His research focuses on peristaltic transport of Newtonian and non-Newtonian fluids, bio-fluid dynamics, heat transfer analysis, and applications of nanofluids in biomedical engineering. He has received several awards including the HEC Scholarship during his Ph.D. and recognition as Best Researcher at Northern University.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <table>
                    <tr>
                        <th>Designation</th>
                        <th>Institution</th>
                        <th>Duration</th>
                    </tr>
                    <tr>
                        <td>Director Advanced Studies & Research</td>
                        <td>Northern University, Nowshera</td>
                        <td>2022 - Present</td>
                    </tr>
                    <tr>
                        <td>Head of Mathematics Department</td>
                        <td>Northern University, Nowshera</td>
                        <td>2019 - Present</td>
                    </tr>
                    <tr>
                        <td>Assistant Professor</td>
                        <td>Northern University, Nowshera</td>
                        <td>2016 - Present</td>
                    </tr>
                    <tr>
                        <td>Lecturer</td>
                        <td>Arid Agricultural University, Rawalpindi</td>
                        <td>2014 (One Semester)</td>
                    </tr>
                    <tr>
                        <td>Lecturer</td>
                        <td>Punjab Group of Colleges, Rawalpindi</td>
                        <td>2011 - 2014</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                        <th>Performance</th>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>Applied Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>2012-2016</td>
                        <td>CGPA: 4.00/4.00</td>
                    </tr>
                    <tr>
                        <td>M.S.</td>
                        <td>Applied Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>2009-2011</td>
                        <td>CGPA: 3.50/4.00</td>
                    </tr>
                    <tr>
                        <td>M.Sc.</td>
                        <td>Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>2006-2008</td>
                        <td>CGPA: 3.66/4.00</td>
                    </tr>
                    <tr>
                        <td>B.Sc.</td>
                        <td>Double Mathematics & Physics</td>
                        <td>Asghar Mall Degree College, Rawalpindi</td>
                        <td>2004-2006</td>
                        <td>1st Division</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Research Supervision</h2>
                
                <h3>Ph.D. Supervised (Completed: 1)</h3>
                <ul>
                    <li><strong>Muhammad Bilal</strong> (Completed: May 2024) - Non-Isothermal flows of nanofluids induced by sinusoidal deformation of the boundary</li>
                </ul>
                
                <h3>M.S./M.Phil. Supervised (Completed: 38)</h3>
                <p>Has successfully supervised 38 M.S./M.Phil. students with research topics primarily focused on fluid mechanics, peristaltic transport, nanofluids, and bio-fluid dynamics.</p>
                
                <h3>Current Research Students</h3>
                <ul>
                    <li>M.Phil.: 14 students (7 with approved synopsis, 7 without approved synopsis)</li>
                    <li>Ph.D.: 2 students (research continues without approved synopsis)</li>
                </ul>
            </div>
            
            <div class="section">
                <h2>Publications</h2>
                <p>Dr. Javid has an extensive publication record with <strong>67+ research articles</strong> in reputable international journals including:</p>
                <ul>
                    <li>Computer Methods and Programs in Biomedicine (IF: 3.632)</li>
                    <li>The European Physical Journal Plus (IF: 3.228)</li>
                    <li>International Journal of Heat and Mass Transfer (IF: 2.34)</li>
                    <li>Meccanica (IF: 1.98)</li>
                    <li>And many other high-impact factor journals</li>
                </ul>
                <p>Total Impact Factor: <strong>200+</strong></p>
                <p><a href="https://scholar.google.com/citations?hl=en&user=DDjOkDOAAAAJ" target="_blank">View Google Scholar Profile</a></p>
            </div>
            
            <div class="section">
                <h2>Awards & Honors</h2>
                <ul>
                    <li>Higher Education Commission (HEC) Scholarship during Ph.D. Studies (2013-2016)</li>
                    <li>Best Researcher in the University (2020-2021)</li>
                    <li>Published largest number of research articles in the university (2020-2021)</li>
                    <li>Produced largest number of research students in mathematics department (2020-2021)</li>
                </ul>
            </div>
            
            <div class="section">
                <h2>Seminars & Workshops Conducted</h2>
                <ul>
                    <li>Applications of Fluid Mechanics (Northern University, Nowshera - 2017)</li>
                    <li>Applications of Mathematics (Northern University, Nowshera - 2018)</li>
                    <li>Applications of Nano-technology (FG Girls Degree College, Nowshera - 2022)</li>
                    <li>Workshop on Teacher Training: How to write Synopsis and Thesis according to university guidelines (Northern University, Nowshera - 2024)</li>
                </ul>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2024 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #333;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.pronouns {
    font-style: italic;
    color: #7f8c8d;
    margin-bottom: 5px;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.contact-info {
    margin: 15px 0;
}

.contact-item {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
}

.contact-item i {
    margin-right: 10px;
    color: #3498db;
    width: 20px;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 15px;
}

.social-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background-color: #3498db;
    color: white;
    border-radius: 50%;
    text-decoration: none;
    transition: background-color 0.3s;
}

.social-icon:hover {
    background-color: #2980b9;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

.advising-schedule .day-schedule {
    display: flex;
    justify-content: space-between;
}

.keywords {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.keyword {
    background-color: #ecf0f1;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.9em;
}

.skills .skill-category {
    margin-bottom: 15px;
}

.skills h4 {
    margin: 0 0 5px 0;
    color: #2c3e50;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

ul {
    padding-left: 20px;
}

footer {
    text-align: center;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #eaeaea;
    color: #7f8c8d;
    font-size: 0.9em;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
    <div id="div38" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/FiazzMath.webp" alt="Fiaz Ur Rehman" class="profile-image">
        <div class="profile-basic-info">
            <h1>Fiaz Ur Rehman</h1>
            <div class="pronouns">(he/him)</div>
            <div class="position">Coordinator Mathematics Department / Assistant Director AS&R</div>
            <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>fiaz@northern.edu.pk</div>
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-envelope"></i> -->
                    <!-- <div>fiazurrehman11@gmail.com</div> -->
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-phone"></i> -->
                    <!-- <div>+92-3455913837</div> -->
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-map-marker-alt"></i> -->
                    <!-- <div>H#NW-34/F Saidpur Road Scheme No 2, New Phagwari, Rawalpindi</div> -->
                </div>
            </div>
            
            <div class="social-links">
                <a href="https://www.researchgate.net/deref/http%3A%2F%2Fdx.doi.org%2F10.1139%2Fcjp-2019-0476" class="social-icon" target="_blank"><i class="fab fa-researchgate"></i></a>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Physical & Biological Sciences</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer & Coordinator</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Student Advising:</div>
                    <div class="advising-schedule">
                        <div class="day-schedule">
                            <span>Monday - Friday</span>
                            <span>9:00 AM - 4:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Fluid Mechanics</span>
                    <span class="keyword">Numerical Analysis</span>
                    <span class="keyword">Artificial Intelligence</span>
                    <span class="keyword">Differential Equations</span>
                    <span class="keyword">Bio-fluid Dynamics</span>
                    <span class="keyword">Mathematical Modeling</span>
                    <span class="keyword">Algorithm Development</span>
                </div>
            </div>

            <div class="section">
                <h2>Teaching Experience</h2>
                <div class="experience-item">
                    <div class="exp-position">Lecturer & Coordinator</div>
                    <div class="exp-institution">Northern University, Nowshera</div>
                    <div class="exp-duration">2020 - Present (3.5+ years)</div>
                </div>
                <div class="experience-item">
                    <div class="exp-position">Lecturer & Course Coordinator</div>
                    <div class="exp-institution">EPICS, Institute of Management Sciences, Rawalpindi</div>
                    <div class="exp-duration">2013 - 2017 (4 years)</div>
                </div>
                <div class="experience-item">
                    <div class="exp-position">Lecturer</div>
                    <div class="exp-institution">Prince Salman Colleges of Professional Education</div>
                    <div class="exp-duration">2009 - 2010 (1 year)</div>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>He is a Lecturer and Coordinator of the Mathematics Department at Northern University, Nowshera. With over 8.5 years of teaching experience across multiple institutions, he has developed strong expertise in mathematics education and departmental coordination.</p>
                
                <p>He holds an M.Phil in Applied Mathematics from Northern University and has demonstrated a strong commitment to both teaching and research. His professional journey includes significant roles at EPICS Institute of Management Sciences and Prince Salman Colleges, where he served as both lecturer and course coordinator.</p>
                
                <p>As Coordinator of the Mathematics Department at Northern University, Fiaz Ur Rehman plays a crucial role in departmental administration, curriculum development, and student guidance, contributing to the academic excellence of the institution.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <table>
                    <tr>
                        <th>Designation</th>
                        <th>Institution</th>
                        <th>Duration</th>
                    </tr>
                    <tr>
                        <td>Lecturer & Coordinator</td>
                        <td>Northern University, Nowshera</td>
                        <td>2020 - Present</td>
                    </tr>
                    <tr>
                        <td>Lecturer & Course Coordinator</td>
                        <td>EPICS, Institute of Management Sciences, Rawalpindi</td>
                        <td>2013 - 2017</td>
                    </tr>
                    <tr>
                        <td>Lecturer</td>
                        <td>Prince Salman Colleges of Professional Education</td>
                        <td>2009 - 2010</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>M.Phil</td>
                        <td>Applied Mathematics</td>
                        <td>Northern University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.Sc</td>
                        <td>Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>B.Sc</td>
                        <td>Double Mathematics & Physics</td>
                        <td>Asghar Mall Degree College, Rawalpindi</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Research & Publications</h2>
                
                <div class="publication-item">
                    <h3>Journal Publication</h3>
                    <p><strong>Khurram Javid</strong>, Zeeshan Asghar, <strong>Fiaz Ur Rehman</strong>, "Biomechanics of electro-kinetically modulated peristaltic motion of bio-fluid through a divergent complex wavy channel"</p>
                    <p><em>Canadian Journal of Physics</em> (2020) | DOI: <a href="https://doi.org/10.1139/cjp-2019-0476" target="_blank">10.1139/cjp-2019-0476</a> | Impact Factor: 1.032</p>
                </div>
                
                <h3>Research Interests</h3>
                <p>My primary research interests lie in <strong>Fluid Mechanics</strong>, where I explore the dynamics and behavior of fluid flow in various contexts. In <strong>Numerical Analysis</strong>, I focus on developing and implementing algorithms for solving mathematical problems numerically, ensuring accuracy and efficiency.</p>
                
                <p>I am interested to work in <strong>Artificial Intelligence</strong> that involves applying mathematical principles to create and optimize intelligent systems. Additionally, I have a deep interest in <strong>Differential Equations</strong>, both ordinary and partial, and their applications in modeling real-world phenomena.</p>
            </div>
            
            <div class="section">
                <h2>Professional Experience Summary</h2>
                <div class="experience-summary">
                    <div class="exp-summary-item">
                        <span class="exp-label">Total Teaching Experience:</span>
                        <span class="exp-value">8.5+ Years</span>
                    </div>
                    <div class="exp-summary-item">
                        <span class="exp-label">Northern University:</span>
                        <span class="exp-value">3.5 Years (2020-Present)</span>
                    </div>
                    <div class="exp-summary-item">
                        <span class="exp-label">EPICS Institute:</span>
                        <span class="exp-value">4 Years (2013-2017)</span>
                    </div>
                    <div class="exp-summary-item">
                        <span class="exp-label">Prince Salman Colleges:</span>
                        <span class="exp-value">1 Year (2009-2010)</span>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2>Departmental Responsibilities</h2>
                <ul>
                    <li>Coordinating mathematics department activities and curriculum</li>
                    <li>Course planning and scheduling</li>
                    <li>Student guidance and academic counseling</li>
                    <li>Departmental administration and management</li>
                    <li>Collaborating with faculty on academic initiatives</li>
                </ul>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2024 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #333;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.pronouns {
    font-style: italic;
    color: #7f8c8d;
    margin-bottom: 5px;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.contact-info {
    margin: 15px 0;
}

.contact-item {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
}

.contact-item i {
    margin-right: 10px;
    color: #3498db;
    width: 20px;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 15px;
}

.social-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background-color: #3498db;
    color: white;
    border-radius: 50%;
    text-decoration: none;
    transition: background-color 0.3s;
}

.social-icon:hover {
    background-color: #2980b9;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.section h3 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

.advising-schedule .day-schedule {
    display: flex;
    justify-content: space-between;
}

.keywords {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.keyword {
    background-color: #ecf0f1;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.9em;
}

.experience-item {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #ecf0f1;
}

.exp-position {
    font-weight: bold;
    color: #2c3e50;
}

.exp-institution {
    color: #3498db;
    font-style: italic;
}

.exp-duration {
    color: #7f8c8d;
    font-size: 0.9em;
}

.experience-summary {
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
}

.exp-summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eaeaea;
}

.exp-summary-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.exp-label {
    font-weight: bold;
    color: #2c3e50;
}

.exp-value {
    color: #3498db;
}

.publication-item {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.publication-item h3 {
    margin-top: 0;
    color: #2c3e50;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

ul {
    padding-left: 20px;
}

footer {
    text-align: center;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #eaeaea;
    color: #7f8c8d;
    font-size: 0.9em;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
    
    .exp-summary-item {
        flex-direction: column;
    }
    
    .exp-value {
        margin-top: 5px;
    }
}
</style>

  


<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #333;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.pronouns {
    font-style: italic;
    color: #7f8c8d;
    margin-bottom: 5px;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.contact-info {
    margin: 15px 0;
}

.contact-item {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
}

.contact-item i {
    margin-right: 10px;
    color: #3498db;
    width: 20px;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 15px;
}

.social-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background-color: #3498db;
    color: white;
    border-radius: 50%;
    text-decoration: none;
    transition: background-color 0.3s;
}

.social-icon:hover {
    background-color: #2980b9;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.section h3 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

.advising-schedule .day-schedule {
    display: flex;
    justify-content: space-between;
}

.keywords {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.keyword {
    background-color: #ecf0f1;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.9em;
}

.skills .skill-category {
    margin-bottom: 15px;
}

.skills h4 {
    margin: 0 0 5px 0;
    color: #2c3e50;
}

.experience-summary {
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
}

.exp-summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eaeaea;
}

.exp-summary-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.exp-label {
    font-weight: bold;
    color: #2c3e50;
}

.exp-value {
    color: #3498db;
}

.research-item {
    margin-bottom: 20px;
}

.references {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.reference-item {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #3498db;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

ul {
    padding-left: 20px;
}

footer {
    text-align: center;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #eaeaea;
    color: #7f8c8d;
    font-size: 0.9em;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
    
    .exp-summary-item {
        flex-direction: column;
    }
    
    .exp-value {
        margin-top: 5px;
    }
    
    table {
        display: block;
        overflow-x: auto;
    }
}
</style>
<div id="div40" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dummy.webp" alt="Aziz ur Rehman" class="profile-image">
        <div class="profile-basic-info">
            <h1>Aziz ur Rehman</h1>
            <div class="position">Lecturer </div>
            <!-- <p>Based in Peshawar & Nowshera area</p> -->
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>

                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Location:</div>
                    <div class="info-content">Peshawar / Nowshera, Khyber Pakhtunkhwa, Pakistan</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Contact:</div>
                    <div class="info-content">azizrehmanktk45@gmail.com • +92 331 9067739</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>He is a medical laboratory technologist and lecturer with practical experience in clinical laboratory testing and teaching. He has worked in multiple hospitals and institutions in Peshawar and completed an MPhil in Molecular Biology. His work includes research projects and multiple publications in medical and health journals.</p>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <table>
                    <tr>
                        <th>Role</th>
                        <th>Institution</th>
                        <th>Duration</th>
                    </tr>
                    <tr>
                        <td>Lecturer in Medical Laboratory Technology</td>
                        <td>Abasyn University Peshawar Ring Road</td>
                        <td>15/07/2022 – Present</td>
                    </tr>
                    <tr>
                        <td>Medical Lab Technologist</td>
                        <td>International Medical Laboratory, Peshawar</td>
                        <td>12/01/2021 – Present</td>
                    </tr>
                    <tr>
                        <td>Lecturer in Medical Laboratory Technology</td>
                        <td>Pakistan Institute of Medical & Management Sciences, Peshawar</td>
                        <td>03/02/2022 – 07/07/2022</td>
                    </tr>
                    <tr>
                        <td>Trainee Medical Laboratory Technologist</td>
                        <td>Lady Reading Hospital – MTI</td>
                        <td>23/09/2020 – 23/04/2021</td>
                    </tr>
                    <tr>
                        <td>Trainee Medical Laboratory Technologist</td>
                        <td>Khyber Teaching Hospital – MTI</td>
                        <td>23/02/2021 – 24/08/2021</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year / Duration</th>
                    </tr>
                    <tr>
                        <td>MPhil (Molecular Biology)</td>
                        <td>Islamia College & University, Peshawar</td>
                        <td>15/02/2022 – 02/05/2024</td>
                    </tr>
                    <tr>
                        <td>B.Sc. (Medical Laboratory Technology)</td>
                        <td>Khyber Medical University / Aziz ur Rehman (program)</td>
                        <td>16/09/2017 – 16/11/2021</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Selected Publications</h2>
                <ul>
                    <li>Levels of Electrolytes, Troponin and association of O2 saturation with D–Dimer and Ferritin in hospitalized COVID-19 patients (2021).</li>
                    <li>Biochemical and Haematological Manifestations as Predictor for Covid-19: A Case-Control Study (2022).</li>
                    <li>To Evaluate the Level of Serum Cholesterol, Uric Acid, Urea, Creatinine and Urine Albumin in Diabetic Patients from Peshawar (2022).</li>
                    <li>Analysis of Coagulation Profiles and Blood Groups Among Healthy Blood Donors (2023).</li>
                    <li>Assessment of Hematological and Biochemical Markers in Dengue Fever: A Cross-Sectional Study (2023).</li>
                    <li>Vitamin A deficiency in HIV-1 infected and uninfected pregnant women in KPK, Pakistan (2023).</li>
                    <li>Awareness and practices regarding thalassemia among parents of transfusion-dependent beta thalassemia patients (2024).</li>
                </ul>
            </div>

            <div class="section">
                <h2>Projects</h2>
                <ul>
                    <li>Using Metagenomics for Detection of Strain Diversity and Microbiome Changes in Multidrug-resistant E. coli of Urinary Tract Infection (MPhil Research Project).</li>
                    <li>Metagenomics Shotgun Sequencing for the Identification of Antibiotic Resistance Genes and Oral Microbiota in Drug-Addicted Individuals (2025 – Current).</li>
                </ul>
            </div>

            <div class="section">
                <h2>Skills & Tools</h2>
                <p>Microsoft Office • R Studio • SPSS • Bioinformatic databases • BLAST, DIAMOND, HMMER, MG-RAST • RNA-Seq • Genome/metagenomics analysis</p>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>


<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
}
</style>
<div id="div41" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.webp" alt="Abdul Hanan" class="profile-image">
        <div class="profile-basic-info">
            <h1>Abdul Hanan Yousufi</h1>
            <div class="position">Lecturer</div>
            <p>Department of Allied Health Sciences</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
              
                <div class="info-item">
                    <div class="info-label">Phone:</div>
                    <div class="info-content">+92 336 9393564 / +92 317 3319131</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>MS Medical Laboratory Sciences</td>
                        <td>Riphah University, Lahore</td>
                        <td>2021–2023</td>
                    </tr>
                    <tr>
                        <td>BS Medical Laboratory Technology</td>
                        <td>Sarhad University of Information & Technology, Peshawar</td>
                        <td>2017–2021</td>
                    </tr>
                    <tr>
                        <td>FSc (Pre-Medical)</td>
                        <td>Muslim Education Complex, Peshawar</td>
                        <td>2016–2017</td>
                    </tr>
                    <tr>
                        <td>Secondary School Certificate (SSC)</td>
                        <td>Ghazi Model School</td>
                        <td>2014–2015</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Lecturer – Maududi Institute, Wahdat Road, Lahore</li>
                    <li>AP / HOD BS Paramedics – Midwest Institute of Sciences, Islamabad (MLT, RAD, Anesthesia)</li>
                    <li>External Member – QEC, Gulrang Institute of Sciences, Malakand</li>
                    <li>Co-Chairperson – Institute Research Committee, Midwest Institute of Sciences, Islamabad</li>
                    <li>Worked at GENETECH Diagnostic Lab, Peshawar (2019–2020)</li>
                    <li>Worked at Al-Khidmat Health Center, Nowshera (2020–2021)</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>


<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
}
</style>
<div id="div42" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.webp" alt="Sharafat Khan" class="profile-image">
        <div class="profile-basic-info">
            <h1>Sharafat Khan</h1>
            <div class="position">Lecturer (Anesthesia)</div>
            <p>Department of Allied Health</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer (Anesthesia)</div>
                </div>
            
                <div class="info-item">
                    <div class="info-label">Phone:</div>
                    <div class="info-content">+92 346 974336</div>
                </div>
             
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>MS (Anesthesia)</td>
                        <td>Superior University</td>
                        <td>In Progress</td>
                    </tr>
                    <tr>
                        <td>MS (Public Health)</td>
                        <td>Abbottabad University of Science & Technology</td>
                        <td>2019–2021</td>
                    </tr>
                    <tr>
                        <td>Bachelor of Science (Anesthesia)</td>
                        <td>Khyber Medical University</td>
                        <td>2014–2018</td>
                    </tr>
                    <tr>
                        <td>Diploma in Anesthesia</td>
                        <td>Medical Faculty KP</td>
                        <td>2012–2014</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Lecturer Anesthesia (Visiting) – Khyber Medical University, Swabi Campus (2016–2023)</li>
                    <li>Lecturer Anesthesia – Razi Institute of Medical Sciences (2018–2020)</li>
                    <li>Lecturer Anesthesia – Regional Institute of Medical Sciences (2022)</li>
                    <li>Assistant Professor – Premier Institute of Health Sciences, Peshawar (March 2023 – Present)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Research submitted for publication.</li>
                    <li>Best Thesis: “Effect of intrathecal midazolam with bupivacaine for spinal block in obstetric patients.”</li>
                    <li>Study on “Assessment of dental health among school-going children.”</li>
                    <li>Excellent teamwork, curriculum development, and problem-solving skills.</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>


<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
}
</style>
<div id="div43" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.webp" alt="Muhammad Saqib" class="profile-image">
        <div class="profile-basic-info">
            <h1>Muhammad Saqib</h1>
            <div class="position">Lecturer</div>
            <p>Department of Allied Health</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
              
                
                <div class="info-item">
                    <div class="info-label">LinkedIn:</div>
                    <div class="info-content">https://www.linkedin.com/in/muhammad-saqib-412178311</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Bs Anesthesia</td>
                        <td>Khyber Medical University</td>
                        <td>2020</td>
                    </tr>
                    <tr>
                        <td>F.Sc Pre Medical</td>
                        <td>Oxford Group of Colleges DAK F.R Kohat</td>
                        <td>2018</td>
                    </tr>
                    <tr>
                        <td>Matric</td>
                        <td>Igra Public School And Girls College Kohat</td>
                        <td>2015</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Demonstrator/Lecturer - Northern University, Nowshera (From Feb 2025)</li>
                    <li>Anesthesia Technologists - DHQ Hospital Kohat (One Year)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Research Project: "Impact of Pre Anesthesia counselling on patients anxiety before a scheduled surgery"</li>
                    <li>Awarded Prime Minister Laptop</li>
                    <li>Organizer, ALS and BLS Workshop KMU-IMS KOHAT</li>
                    <li>Multiple certificates from European society of regional anesthesia and pain therapy</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
}
</style>
<div id="div44" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.webp" alt="Shayan Khan Khattak" class="profile-image">
        <div class="profile-basic-info">
            <h1>Shayan Khan Khattak</h1>
            <div class="position">Junior Lecturer</div>
            <p>Department of Radiology</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Junior Lecturer</div>
                </div>
              
              
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Diagnostic Ultrasound</td>
                        <td>NTTC Punjab</td>
                        <td>2024-2025</td>
                    </tr>
                    <tr>
                        <td>Bachelor of Science in Radiology</td>
                        <td>Khyber Medical University</td>
                        <td>2019-2023</td>
                    </tr>
                    <tr>
                        <td>F.Sc (Pre-Medical)</td>
                        <td>BISE Mardan</td>
                        <td>2016-2018</td>
                    </tr>
                    <tr>
                        <td>Matric</td>
                        <td>BISE Mardan</td>
                        <td>2014-2016</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Ultrasound Technologist (Feb 2025 - May 2025)</li>
                    <li>X-Ray Technologist - Zeerak Diagnostic Center, Nowshera (Apr 2024 - Feb 2025)</li>
                    <li>Internee X-ray Technician - QHAMC, Nowshera (Apr 2023 - Jun 2023)</li>
                    <li>Internee CT Technician - LRH, Peshawar (Jul 2022 - Sep 2022)</li>
                    <li>Internee X-ray Technician - IKD, Peshawar (Jan 2021 - Feb 2021)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Project: "Role of ultrasound in the first Trimester pregnancy"</li>
                    <li>Excellent Computer Skills + MS Office</li>
                    <li>Excellent Ultrasound Reporting</li>
                    <li>Hands on practice on general CT scan procedures</li>
                    <li>All types of General X-rays</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
}
</style>
<div id="div45" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/abdulmajeed.webp" alt="Abdul Majeed" class="profile-image">
        <div class="profile-basic-info">
            <h1>Abdul Majeed</h1>
            <div class="position">Coordinator Allied Health / Junior Lecturer</div>
            <p>Department of Allied Health</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Coordinator Allied Health / Junior Lecturer</div>
                </div>
               
               
             
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Bachelor of Science in Medical Lab Technology</td>
                        <td>IHS-KMU Peshawar</td>
                        <td>2019-2023</td>
                    </tr>
                    <tr>
                        <td>HSSC Pre-Medical</td>
                        <td>BISE Mardan</td>
                        <td>2016-2019</td>
                    </tr>
                    <tr>
                        <td>SSC Science</td>
                        <td>BISE Mardan</td>
                        <td>2014-2016</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Junior Lecturer and Coordinator - Department of Allied Health Sciences, Northern University (September 2024 - Present)</li>
                    <li>MLT Lecturer - Amanullah Khan Medical and Nursing Institute Nowshera (January 2024 - Present)</li>
                    <li>Medical Lab Technologist - NMC (4 Months)</li>
                    <li>Medical Lab Technologist Trainee - Hayatabad Medical Complex Peshawar (5 Months Pathology + 3 Months Phlebotomy)</li>
                    <li>Medical Lab Technologist Trainee - Institute of Kidney Disease Peshawar (3 Months)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Certified from WHO in Personal Protective Equipment (PPE)</li>
                    <li>Expert in Specimen Collection and Processing</li>
                    <li>Skilled in Hematology, Clinical Chemistry, and Blood Banking</li>
                    <li>Proficient in Microscopy and Virology Testing</li>
                    <li>Strong theoretical knowledge in various Pathology departments</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>


    <div id="div46" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/SaqibAH.webp" alt="Muhammad Saqib" class="profile-image">
        <div class="profile-basic-info">
            <h1>Muhammad Saqib</h1>
            <div class="position">Junior Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Junior Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>BS</td>
                        <td>Anesthesia Technology</td>
                        <td>Khyber Medical University</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
   <div id="div47" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Librarain.webp" alt="Muhammad Mansoor" class="profile-image">
        <div class="profile-basic-info">
            <h1>Muhammad Mansoor</h1>
            <div class="position">Lab Assistant</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lab Assistant</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>BSc</td>
                        <td>Botany & Zoology</td>
                        <td>University of Peshawar</td>
                    </tr>
                    <tr>
                        <td>Diploma</td>
                        <td>Anesthesia</td>
                        <td>Swabi</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
      <div id="div48" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Mubsir Ahmad (Assistent Professor)2.webp" alt="Dr. Mubashir Ahmad" class="profile-image">
    <div class="profile-basic-info">
      <h1>Dr. Mubashir Ahmad</h1>
      <div class="position">HoD BA / Assistant Professor</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>
        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">HoD BA / Assistant Professor</div>
        </div>
        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>PhD</td>
            <td>Business Administration</td>
            <td>SZABIST</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Management Science</td>
            <td>COMSATS Institute of IT</td>
          </tr>
          <tr>
            <td>MBA</td>
            <td>HRM</td>
            <td>IMS, University of Peshawar</td>
          </tr>
          <tr>
            <td>BSc</td>
            <td>Computer Science</td>
            <td>University of Peshawar</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
       <div id="div49" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Khurram Shahzad2.webp" alt="Khurram Shahzad" class="profile-image">
    <div class="profile-basic-info">
      <h1>Khurram Shahzad</h1>
      <div class="position">Assistant Professor</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Assistant Professor</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D. (In Progress)</td>
            <td>Management Science</td>
            <td>Qurtuba University</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MBA</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>BBA</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
    <div id="div50" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Shumaila Malik2.webp" alt="Dr. Shumaila Malik" class="profile-image">
    <div class="profile-basic-info">
      <h1>Dr. Shumaila Malik</h1>
      <div class="position">Controller of Examinations</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Controller of Examinations</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

      

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday - Friday</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D.</td>
            <td>Education</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>M.Phil.</td>
            <td>Education</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MBA</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
    <div id="div51" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Fazal Hussain-4.webp" alt="Fazal Hussain" class="profile-image">
        <div class="profile-basic-info">
            <h1>Fazal Hussain</h1>
            <div class="position">Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Status</th>
                    </tr>
                    <tr>
                        <td>PhD</td>
                        <td>Management Sciences Finance</td>
                        <td>Abdul Wali Khan University</td>
                        <td>In Progress</td>
                    </tr>
                    <tr>
                        <td>MS</td>
                        <td>Management Sciences Finance</td>
                        <td>Abdul Wali Khan University</td>
                        <td>Completed</td>
                    </tr>
                    <tr>
                        <td>BBA (HONS)</td>
                        <td>-</td>
                        <td>Hazara University</td>
                        <td>Completed</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
     <div id="div52" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Abid Jamil2.webp" alt="Abid Jamil" class="profile-image">
    <div class="profile-basic-info">
      <h1>Abid Jamil</h1>
      <div class="position">Lecturer</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Lecturer</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

        <div class="info-item">
          <div class="info-label">Contact:</div>
          <div class="info-content">+92 321 5383873</div>
        </div>

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D. (In Progress)</td>
            <td>Education</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Business Administration</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>M.Sc.</td>
            <td>Economics and Finance</td>
            <td>International Islamic University, Islamabad (IIUI)</td>
          </tr>
          <tr>
            <td>M.Sc.</td>
            <td>Human Resource Management</td>
            <td>Virtual University (VU)</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

    <div id="div53" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Dr Shoaib Munawar.webp" alt="Dr. Shoaib Munawar" class="profile-image">
    <div class="profile-basic-info">
      <h1>Dr. Shoaib Munawar</h1>
      <div class="position">Dean FEIT</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Dean FEIT</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>



        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D.</td>
            <td>Electrical and Computer Engineering</td>
            <td>International Islamic University, Islamabad (IIUI)</td>
          </tr>
          <tr>
            <td>MS</td>
            <td>Electrical Engineering</td>
            <td>University of Engineering and Technology (UET)</td>
          </tr>
          <tr>
            <td>BS</td>
            <td>Electrical Engineering</td>
            <td>University of WAH</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
   <div id="div54" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Muhammad-Athar2.webp" alt="Muhammad Athar" class="profile-image">
        <div class="profile-basic-info">
            <h1>Muhammad Athar</h1>
            <div class="position">HoD CS / Assistant Professor</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">HoD CS / Assistant Professor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>PhD</td>
                        <td>Computer Science (In Progress)</td>
                        <td>CUST</td>
                    </tr>
                    <tr>
                        <td>MS</td>
                        <td>Computer Science</td>
                        <td>MAJU</td>
                    </tr>
                    <tr>
                        <td>MCS</td>
                        <td>Computer Science</td>
                        <td>IU</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
  <div id="div55" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/NaseerSb.webp" alt="Dr. Naseer Ahmed Sajid" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Naseer Ahmed Sajid</h1>
            <div class="position">Assistant Professor</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>PhD</td>
                        <td>-</td>
                        <td>Quaid-i-Azam University Islamabad</td>
                    </tr>
                    <tr>
                        <td>MS</td>
                        <td>Computer Science</td>
                        <td>Gandhara University Peshawar</td>
                    </tr>
                    <tr>
                        <td>MSc</td>
                        <td>-</td>
                        <td>University of Peshawar</td>
                    </tr>
                    <tr>
                        <td>BSc</td>
                        <td>-</td>
                        <td>University of Peshawar</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
<div id="div56" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dr Shehzad Hameed.webp" alt="Dr. Shehzad Hameed" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Shehzad Hameed</h1>
            <div class="position">Assistant Professor</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>PhD</td>
                        <td>-</td>
                        <td>Quaid-i-Azam University Islamabad</td>
                    </tr>
                    <tr>
                        <td>MS</td>
                        <td>Computer Science</td>
                        <td>Gandhara University Peshawar</td>
                    </tr>
                    <tr>
                        <td>MSc</td>
                        <td>-</td>
                        <td>University of Peshawar</td>
                    </tr>
                    <tr>
                        <td>BSc</td>
                        <td>-</td>
                        <td>University of Peshawar</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
<div id="div57" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/zeeshannajam.webp" alt="Dr. Zeeshan Najam" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Zeeshan Najam</h1>
            <div class="position">Associate Professor</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>PhD</td>
                        <td>Computer Architecture</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>MS</td>
                        <td>Computer Systems Engineering</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>BS</td>
                        <td>Electronics Engineering</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
 <div id="div58" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Abdul-Rehman2.webp" alt="Abdul Rehman" class="profile-image">
        <div class="profile-basic-info">
            <h1>Abdul Rehman</h1>
            <div class="position">Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>MS</td>
                        <td>Computer Science</td>
                        <td>Iqra University</td>
                    </tr>
                    <tr>
                        <td>MCS</td>
                        <td>Computer Science</td>
                        <td>BIIT, PMAS-AAUR</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
       <div  id="div59" class="  content-div">
        <div class="profile-header">
            <img src="assets/img/faculty/abdulbasit.webp" alt="Dr. Muhammad Asif Javed" class="profile-image">
            <div class="profile-basic-info">
                <h1>Abdul Basit</h1>
                <div class="pronouns">(he/him)</div>
                <div class="position">Lecturer</div>
                <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>asif.javed@math.uol.edu.pk</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>rana_asif.jiui@yahoo.com</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>03345372531</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>Ground floor Department of Mathematics, Stone ware Block</div>
                    </div>
                </div>
                
                <div class="social-links">
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-researchgate"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-google-scholar"></i></a>
                </div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="sidebar">
                <div class="section">
                    <h2>Quick Info</h2>
                    
                    <div class="info-item">
                        <div class="info-label">Department:</div>
                        <div class="info-content">Department of Physical Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Faculty:</div>
                        <div class="info-content">Faculty of Physical & Biological Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Position:</div>
                        <div class="info-content">Associate Professor & Chairperson</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Office Location:</div>
                        <div class="info-content">Ground floor, Department of Mathematics</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Student Advising:</div>
                        <div class="advising-schedule">
                            <div class="day-schedule">
                                <span>Monday - Friday</span>
                                <span>9:00 AM - 4:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>Research Keywords</h2>
                    <div class="keywords">
                        <span class="keyword">Blood Flow problems</span>
                        <span class="keyword">Polymer Processing</span>
                        <span class="keyword">Newtonian fluids</span>
                        <span class="keyword">Non-Newtonian fluids</span>
                        <span class="keyword">Fluid mechanics</span>
                        <span class="keyword">Heat transfer analysis</span>
                        <span class="keyword">Numerical Analysis</span>
                    </div>
                </div>
            </div>
            
            <div class="content">
                <div class="section">
                    <h2>Biography</h2>
                    <p>Dr. Muhammad Asif Javed is an Associate Professor and Chairperson of the Department of Mathematics at The University of Chenab, Gujrat. He has completed his M.Phil. and Ph.D. degrees from the International Islamic University, Islamabad, Pakistan in the field of Fluid Mechanics. He also received a fully funded indigenous scholarship from the Higher Education Commission (HEC) Pakistan during his Ph.D.</p>
                    
                    <p>He has 20 publications in HEC recognized journals with impact factors. His career started at the University of Lahore where he served as an Assistant Professor. His core areas of interest are fluid mechanics, polymer processing flows, heat transfer analysis, as well as blood flow problems. Along with his extensive experience in teaching mathematics courses, he also has vast experience in supervising research students at the M.Phil level.</p>
                </div>
                
                <div class="section">
                    <h2>Academic Appointments</h2>
                    <table>
                        <tr>
                            <th>Designation</th>
                            <th>Institution</th>
                            <th>Duration</th>
                        </tr>
                        <tr>
                            <td>Associate Professor & Chairperson</td>
                            <td>The University of Chenab, Gujrat, Pakistan</td>
                            <td>1st May 2022 - Present</td>
                        </tr>
                        <tr>
                            <td>Assistant Professor</td>
                            <td>The University of Lahore, Gujrat Campus, Pakistan</td>
                            <td>21 August 2017 - 30 April 2022</td>
                        </tr>
                        <tr>
                            <td>Visiting Lecturer</td>
                            <td>International Islamic University, Islamabad, Pakistan</td>
                            <td>February 2015 – June 2016</td>
                        </tr>
                        <tr>
                            <td>Lecturer</td>
                            <td>Fazaia Inter College, Jinnah Camp, Rawalpindi</td>
                            <td>January 2012 – April 2016</td>
                        </tr>
                        <tr>
                            <td>Subject Teacher</td>
                            <td>Fauji Foundation Model School, Faisalabad</td>
                            <td>January 2008 – May 2009</td>
                        </tr>
                    </table>
                </div>
                
                <div class="section">
                    <h2>Teaching & Research</h2>
                    
                    <h3>Teaching Interests</h3>
                    <p>Applied Mathematics courses of BS and M.Phil programs</p>
                    
                    <h3>Research Interests</h3>
                    <p>Fluid Mechanics, Numerical Analysis, Polymer Processing Flows, Heat Transfer Analysis, Blood Flow Problems</p>
                    
                    <h3>Fields of Research (FoR)</h3>
                    <p>Fluid Mechanics, Numerical Analysis</p>
                </div>
                
                <div class="section">
                    <h2>Education</h2>
                    <table>
                        <tr>
                            <th>Degree</th>
                            <th>Field</th>
                            <th>Institution</th>
                            <th>Year</th>
                        </tr>
                        <tr>
                            <td>Ph.D.</td>
                            <td>Fluid Mechanics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2017</td>
                        </tr>
                        <tr>
                            <td>M.Phil.</td>
                            <td>Mathematics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2012</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <footer>
            <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
        </footer>
    </div>
   <div id="div60" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Muhammad Ali.webp" alt="Muhammad Ali" class="profile-image">
        <div class="profile-basic-info">
            <h1>Muhammad Ali</h1>
            <div class="position">Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>MS</td>
                        <td>Information Technology</td>
                        <td>Quaid e Azam University</td>
                    </tr>
                    <tr>
                        <td>BS</td>
                        <td>Information Technology</td>
                        <td>Quaid-i-Azam University</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
   <div id="div600" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.webp" alt="Muhammad Ali" class="profile-image">
        <div class="profile-basic-info">
            <h1>Muhammad Ramzan</h1>
            <div class="position">Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
<div id="div61" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/naveed.webp" alt="Naveed Ahmed" class="profile-image">
        <div class="profile-basic-info">
            <h1>Naveed Ahmed</h1>
            <div class="position">Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>MS</td>
                        <td>-</td>
                        <td>University of Chemical Technology Beijing, China</td>
                    </tr>
                    <tr>
                        <td>BS</td>
                        <td>-</td>
                        <td>Islamia College University</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
    <div id="div62" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.webp" alt="Junaid Iqbal" class="profile-image">
        <div class="profile-basic-info">
            <h1>Junaid Iqbal</h1>
            <div class="position">Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>MSCS</td>
                        <td>Computer Science</td>
                        <td>Kohat University of Science and Technology</td>
                    </tr>
                    <tr>
                        <td>BSCS</td>
                        <td>Computer Science</td>
                        <td>Comsats University, Islamabad</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
   <div id="div63" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.webp" alt="Junaid Yousaf" class="profile-image">
        <div class="profile-basic-info">
            <h1>Junaid Yousaf</h1>
            <div class="position">Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>MS</td>
                        <td>Computer Science</td>
                        <td>GIKI</td>
                    </tr>
                    <tr>
                        <td>BS</td>
                        <td>Software Engineering</td>
                        <td>Islamia College</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
     <div  id="div64" class="  content-div">
        <div class="profile-header">
            <img src="assets/img/faculty/Tahir-Javed2.webp" alt="Dr. Muhammad Asif Javed" class="profile-image">
            <div class="profile-basic-info">
                <h1>Tahir Javed  </h1>
                <div class="pronouns">(he/him)</div>
                <div class="position">Lecturer</div>
                <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>asif.javed@math.uol.edu.pk</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>rana_asif.jiui@yahoo.com</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>03345372531</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>Ground floor Department of Mathematics, Stone ware Block</div>
                    </div>
                </div>
                
                <div class="social-links">
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-researchgate"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-google-scholar"></i></a>
                </div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="sidebar">
                <div class="section">
                    <h2>Quick Info</h2>
                    
                    <div class="info-item">
                        <div class="info-label">Department:</div>
                        <div class="info-content">Department of Physical Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Faculty:</div>
                        <div class="info-content">Faculty of Physical & Biological Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Position:</div>
                        <div class="info-content">Associate Professor & Chairperson</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Office Location:</div>
                        <div class="info-content">Ground floor, Department of Mathematics</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Student Advising:</div>
                        <div class="advising-schedule">
                            <div class="day-schedule">
                                <span>Monday - Friday</span>
                                <span>9:00 AM - 4:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>Research Keywords</h2>
                    <div class="keywords">
                        <span class="keyword">Blood Flow problems</span>
                        <span class="keyword">Polymer Processing</span>
                        <span class="keyword">Newtonian fluids</span>
                        <span class="keyword">Non-Newtonian fluids</span>
                        <span class="keyword">Fluid mechanics</span>
                        <span class="keyword">Heat transfer analysis</span>
                        <span class="keyword">Numerical Analysis</span>
                    </div>
                </div>
            </div>
            
            <div class="content">
                <div class="section">
                    <h2>Biography</h2>
                    <p>Dr. Muhammad Asif Javed is an Associate Professor and Chairperson of the Department of Mathematics at The University of Chenab, Gujrat. He has completed his M.Phil. and Ph.D. degrees from the International Islamic University, Islamabad, Pakistan in the field of Fluid Mechanics. He also received a fully funded indigenous scholarship from the Higher Education Commission (HEC) Pakistan during his Ph.D.</p>
                    
                    <p>He has 20 publications in HEC recognized journals with impact factors. His career started at the University of Lahore where he served as an Assistant Professor. His core areas of interest are fluid mechanics, polymer processing flows, heat transfer analysis, as well as blood flow problems. Along with his extensive experience in teaching mathematics courses, he also has vast experience in supervising research students at the M.Phil level.</p>
                </div>
                
                <div class="section">
                    <h2>Academic Appointments</h2>
                    <table>
                        <tr>
                            <th>Designation</th>
                            <th>Institution</th>
                            <th>Duration</th>
                        </tr>
                        <tr>
                            <td>Associate Professor & Chairperson</td>
                            <td>The University of Chenab, Gujrat, Pakistan</td>
                            <td>1st May 2022 - Present</td>
                        </tr>
                        <tr>
                            <td>Assistant Professor</td>
                            <td>The University of Lahore, Gujrat Campus, Pakistan</td>
                            <td>21 August 2017 - 30 April 2022</td>
                        </tr>
                        <tr>
                            <td>Visiting Lecturer</td>
                            <td>International Islamic University, Islamabad, Pakistan</td>
                            <td>February 2015 – June 2016</td>
                        </tr>
                        <tr>
                            <td>Lecturer</td>
                            <td>Fazaia Inter College, Jinnah Camp, Rawalpindi</td>
                            <td>January 2012 – April 2016</td>
                        </tr>
                        <tr>
                            <td>Subject Teacher</td>
                            <td>Fauji Foundation Model School, Faisalabad</td>
                            <td>January 2008 – May 2009</td>
                        </tr>
                    </table>
                </div>
                
                <div class="section">
                    <h2>Teaching & Research</h2>
                    
                    <h3>Teaching Interests</h3>
                    <p>Applied Mathematics courses of BS and M.Phil programs</p>
                    
                    <h3>Research Interests</h3>
                    <p>Fluid Mechanics, Numerical Analysis, Polymer Processing Flows, Heat Transfer Analysis, Blood Flow Problems</p>
                    
                    <h3>Fields of Research (FoR)</h3>
                    <p>Fluid Mechanics, Numerical Analysis</p>
                </div>
                
                <div class="section">
                    <h2>Education</h2>
                    <table>
                        <tr>
                            <th>Degree</th>
                            <th>Field</th>
                            <th>Institution</th>
                            <th>Year</th>
                        </tr>
                        <tr>
                            <td>Ph.D.</td>
                            <td>Fluid Mechanics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2017</td>
                        </tr>
                        <tr>
                            <td>M.Phil.</td>
                            <td>Mathematics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2012</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <footer>
            <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
        </footer>
    </div>
    <div id="div65" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Anees2.webp" alt="Anees Khan" class="profile-image">
    <div class="profile-basic-info">
      <h1>Anees Khan</h1>
      <div class="position">Junior Lecturer</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>
        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Junior Lecturer</div>
        </div>
        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>BS</td>
            <td>Computer Science</td>
            <td>Northern University</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
    <div id="div66" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Haseeen.webp" alt="Haseen Ali" class="profile-image">
        <div class="profile-basic-info">
            <h1>Haseen Ali</h1>
            <div class="position">Junior Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Junior Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>BS</td>
                        <td>Computer Science</td>
                        <td>Abbotabad University of Science and Technology</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
  <div id="div67" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dummy.webp" alt="Hammad Ahmad" class="profile-image">
        <div class="profile-basic-info">
            <h1>Hammad Ahmad</h1>
            <div class="position">Junior Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Junior Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>Educational qualifications</td>
                        <td>to be added</td>
                        <td>to be added</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
<div id="div68" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/mahmed.webp" alt="Muhammad Ahmed" class="profile-image">
        <div class="profile-basic-info">
            <h1>Muhammad Ahmed</h1>
            <div class="position">Junior Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Junior Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>BSCS</td>
                        <td>Computer Science</td>
                        <td>BIIT</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
    <div id="div69" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/sanaullahsir.webp" alt="Sana Ullah" class="profile-image">
    <div class="profile-basic-info">
      <h1>Sana Ullah</h1>
      <div class="position">Junior Lecturer</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">Junior Lecturer</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

      

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday - Friday</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>BS</td>
            <td>Computer Science</td>
            <td>Abbottabad University of Science and Technology</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
<div id="div70" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/alyan1.webp" alt="Syed Alyan ud Din" class="profile-image">
        <div class="profile-basic-info">
            <h1>Syed Alyan ud Din</h1>
            <div class="position">Junior Lecturer</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Junior Lecturer</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>BS</td>
                        <td>Computer Science</td>
                        <td>Northern University</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
  <div id="div71" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Haider Ali2.webp" alt="Haider Ali" class="profile-image">
        <div class="profile-basic-info">
            <h1>Haider Ali</h1>
            <div class="position">Lab Assistant</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lab Assistant</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>Educational qualifications</td>
                        <td>to be added</td>
                        <td>to be added</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
   <div id="div72" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Saif ( lab assistant ).webp" alt="Saif ur Rehman" class="profile-image">
        <div class="profile-basic-info">
            <h1>Saif ur Rehman</h1>
            <div class="position">Lab Assistant</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lab Assistant</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>Educational qualifications</td>
                        <td>to be added</td>
                        <td>to be added</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
<div id="div73" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dr. M Naeemullah.webp" alt="Prof. Dr. Muhammad Naeemullah Bajwa" class="profile-image">
        <div class="profile-basic-info">
            <h1>Prof. Dr. Muhammad Naeemullah Bajwa</h1>
            <div class="position">Dean FASS / Professor (Education)</div>
            <p>Department of Education</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Dean FASS / Professor (Education)</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email:</div>
                    <div class="info-content">becpakistan@gmail.com<br>naeemullah@northern.edu.pk</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phone:</div>
                    <div class="info-content">+92 333 5103657</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Specialization:</div>
                    <div class="info-content">Educational Research, Teacher Education</div>
                </div>
                <div class="info-item">
                    <div class="info-label">HEC Status:</div>
                    <div class="info-content">HEC Approved Supervisor</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>UIER, University of Arid Agriculture, Rawalpindi</td>
                        <td>2007</td>
                    </tr>
                    <tr>
                        <td>M.A. (English)</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1993</td>
                    </tr>
                    <tr>
                        <td>B.Ed.</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1986</td>
                    </tr>
                    <tr>
                        <td>B.Sc.</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1982</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Dean FASS - Northern University, Nowshera (August 2025 - Present)</li>
                    <li>Professor/HOD - Northern University, Nowshera (March 2024 - Present)</li>
                    <li>Associate Professor/HOD - Northern University, Nowshera (February 2020 - February 2024)</li>
                    <li>Director/Professor - SOUL Institute, Riphah International University (April 2014 - January 2020)</li>
                    <li>Additional Registrar/Assistant Professor - Federal Urdu University (April 2013 - April 2014)</li>
                    <li>Associate Professor - Northern University (January 2012 - March 2013)</li>
                    <li>Associate Professor - F.J. College of Education (March 2011 - January 2012)</li>
                    <li>Assistant Professor - National Institute of Science & Technical Education (October 2009 - March 2011)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Supervised 14 M.Phil and 9 Ph.D. research scholars</li>
                    <li>Published 45+ research papers in national and international journals</li>
                    <li>Author of 2 books on education</li>
                    <li>Ph.D. Thesis: "Comparative Study of Curricula, Teaching Methodology and Examination System of GCE (A-level) and F.Sc. Level in Basic Sciences"</li>
                    <li>Presented papers in national conferences and seminars</li>
                    <li>Recipient of awards and appreciation certificates from HEC and Ministry of Education</li>
                    <li>Participated in numerous faculty development programs and workshops</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>
<div id="div74" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Sajid Rehman-2.webp" alt="Dr. Sajid Rehman" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Sajid Rehman</h1>
            <div class="position">Assistant Professor (Education)</div>
            <p>Department of Education</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor (Education)</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Email:</div> -->
                    <!-- <div class="info-content">drsajid.rehman2019@gmail.com</div> -->
                </div>
               
                <div class="info-item">
                    <div class="info-label">Specialization:</div>
                    <div class="info-content">Quality of Higher Education</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Address:</div> -->
                    <!-- <div class="info-content">House #18, Street #13-D, Police Colony Bhatta Road, Koral Islamabad</div> -->
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>UIER, University of Arid Agriculture, Rawalpindi</td>
                        <td>2008</td>
                    </tr>
                    <tr>
                        <td>M.Sc. (Economics)</td>
                        <td>Allama Iqbal Open University, Islamabad</td>
                        <td>1999</td>
                    </tr>
                    <tr>
                        <td>B.Ed.</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1985</td>
                    </tr>
                    <tr>
                        <td>B.A.</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1983</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Assistant Professor (Education) - Northern University, Nowshera (September 2019 - Present)</li>
                    <li>Assistant Professor (Education) - SOUL Institute Haripur, Riphah International University (January 2016 - September 2019)</li>
                    <li>Assistant Professor (Education) - Saint Paul College of Education, Rawalpindi (September 2010 - December 2015)</li>
                    <li>Assistant Professor (Education) - Sarhad University (September 2008 - August 2010)</li>
                    <li>Visiting Lecturer - Khwarizmi Institute of Science & Technology (August 2003 - December 2007)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Supervised 5 M.Phil and 4 Ph.D. research scholars</li>
                    <li>Published 26+ research papers in national and international journals</li>
                    <li>Ph.D. Thesis: "A Study of Quantitative Assessment and Relative Significance of Elements of Quality of Higher Education"</li>
                    <li>Presented papers in national conferences including at Quaid-e-Azam's alma mater</li>
                    <li>Evaluated 12 M.Ed/M.Phil theses as external examiner</li>
                    <li>Specialization in Quality of Higher Education research</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
   
<div id="div76" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Rabia Tabassum.webp" alt="Prof. Dr. Rabia Tabassum" class="profile-image">
        <div class="profile-basic-info">
            <h1>Prof. Dr. Rabia Tabassum</h1>
            <div class="position">Professor </div>
            <p>Department of Education</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Professor</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Email:</div> -->
                    <!-- <div class="info-content">rabiatabassum227@gmail.com</div> -->
                </div>
             
                <div class="info-item">
                    <div class="info-label">Specialization:</div>
                    <div class="info-content">Curriculum Development, Educational Research</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Address:</div> -->
                    <!-- <div class="info-content">House No. 261, Street No. 16, Block C, B-17, Multi Gardens, Islamabad</div> -->
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>Pir Mehr Ali Shah Arid Agriculture University, Rawalpindi</td>
                        <td>2004</td>
                    </tr>
                    <tr>
                        <td>M.Ed.</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>2001</td>
                    </tr>
                    <tr>
                        <td>B.Ed.</td>
                        <td>Gomal University, Dera Ismail Khan</td>
                        <td>1982</td>
                    </tr>
                    <tr>
                        <td>B.Sc.</td>
                        <td>Peshawar University, Peshawar</td>
                        <td>1978</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Professor  - Northern University, Nowshera (Present)</li>
                    <li>Professor & Head - Northern University, Nowshera (October 2016 - Present)</li>
                    <li>Associate Professor & Head - Northern University, Nowshera (September 2014 - September 2016)</li>
                    <li>Assistant Professor - University of Haripur (March 2013 - July 2014)</li>
                    <li>Assistant Professor - University of Arid Agriculture, Rawalpindi (August 2002 - December 2008)</li>
                    <li>Visiting Faculty - International Islamic University, Islamabad (September 2006 - June 2007)</li>
                    <li>Trained Graduate Teacher - Federal Directorate of Education, Islamabad (October 1985 - August 1995)</li>
                    <li>Senior English Teacher - Govt. Girls High School Havelian, Abbottabad (October 1983 - October 1985)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Supervised 29 Ph.D., 12 M.Phil, and 2 M.Sc. research scholars</li>
                    <li>Published 46+ research papers in national and international journals</li>
                    <li>Ph.D. Thesis: "Effect of Computer-Assisted Instruction (CAI) on the Secondary School Students' Achievement in Science"</li>
                    <li>Presented research papers in international conferences in Turkey, Malaysia, and Pakistan</li>
                    <li>Specialization in Curriculum Development and Educational Research</li>
                    <li>Extensive experience in teacher education and educational technology</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
<div id="div77" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Iqbal Majoka2.webp" alt="Prof. Dr. Muhammad Iqbal Majoka" class="profile-image">
        <div class="profile-basic-info">
            <h1>Prof. Dr. Muhammad Iqbal Majoka</h1>
            <div class="position">Professor (Education)</div>
            <p>Department of Education</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Professor (Education)</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Email:</div> -->
                    <!-- <div class="info-content">iqbalmajoka@yahoo.com<br>iqbalmajoka@gmail.com</div> -->
                </div>
              
                <div class="info-item">
                    <div class="info-label">Status:</div>
                    <div class="info-content">Retired Professor (Hazara University)</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Address:</div> -->
                    <!-- <div class="info-content">Ahmadabad Shumali, P.O. Majoka, Tehsil Noor Pur Thal, District Khushab</div> -->
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>University of Arid Agriculture, Rawalpindi</td>
                        <td>2004</td>
                    </tr>
                    <tr>
                        <td>M.Ed. (Teacher Education)</td>
                        <td>University of Arid Agriculture, Rawalpindi</td>
                        <td>2000</td>
                    </tr>
                    <tr>
                        <td>M.Sc. (Applied Mathematics)</td>
                        <td>University of Karachi</td>
                        <td>1987</td>
                    </tr>
                    <tr>
                        <td>B.Ed. (Physics & Mathematics)</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1993</td>
                    </tr>
                    <tr>
                        <td>B.Sc.</td>
                        <td>Government College Sargodha</td>
                        <td>1984</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Professor - Department of Education, Hazara University, Mansehra (2006-2022)</li>
                    <li>Research Supervision - Northern University, Nowshera (Present)</li>
                    <li>Mathematics Teacher - Higher Secondary Schools, Punjab Government (2003-2005)</li>
                    <li>Physics & Mathematics Teacher - Secondary Level (1988-2003)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Supervised 14 Ph.D. and 61 M.Phil research scholars</li>
                    <li>Published 51+ research papers in national and international journals</li>
                    <li>Author of 2 book chapters on academic writing and teacher education</li>
                    <li>Ph.D. Thesis: "Effect of Cooperative Learning on Academic Achievement of Secondary School Students in Mathematics"</li>
                    <li>Principal Investigator for HEC research project on "Students Development at University Campus"</li>
                    <li>Presented research papers in international conferences in Malaysia, Australia, and Pakistan</li>
                    <li>Participated in numerous workshops and training programs on teacher education and research methodology</li>
                    <li>Member of various academic boards and editorial committees</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
<div id="div78" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Jamil Bajwa2.webp" alt="Prof. Dr. Muhammad Jamil Bajwa" class="profile-image">
        <div class="profile-basic-info">
            <h1>Prof. Dr. Muhammad Jamil Bajwa</h1>
            <div class="position">Professor (Education)</div>
            <p>Department of Education</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Professor (Education)</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Email:</div> -->
                    <!-- <div class="info-content">jamilbajwa@yahoo.com</div> -->
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Phone:</div> -->
                    <!-- <div class="info-content">+92-03335106376<br>+92-51-2306316</div> -->
                </div>
                <div class="info-item">
                    <div class="info-label">Former Position:</div>
                    <div class="info-content">Director/Professor, Federal College of Education, Islamabad</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Address:</div> -->
                    <!-- <div class="info-content">House# 24, St # 30, Sector G-13/2, Islamabad</div> -->
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>Northern University, Nowshera</td>
                        <td>2013</td>
                    </tr>
                    <tr>
                        <td>M.A. (Assessment and Evaluation)</td>
                        <td>University of Melbourne, Australia</td>
                        <td>2009</td>
                    </tr>
                    <tr>
                        <td>M.A. (Education)</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1987</td>
                    </tr>
                    <tr>
                        <td>B.A.</td>
                        <td>University of the Punjab, Lahore</td>
                        <td>1985</td>
                    </tr>
                    <tr>
                        <td>Diploma of Associate Engineer (Electrical)</td>
                        <td>-</td>
                        <td>1981</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Professor - Northern University, Nowshera (2024 - Present)</li>
                    <li>Programme Coordinator - Tanzeem Al Lissan, Faisalabad (2020-2024)</li>
                    <li>Director/Professor - Federal College of Education, Islamabad (2019-2020)</li>
                    <li>Associate Professor - Federal College of Education, Islamabad (2012-2019)</li>
                    <li>National Coordinator - National Education Assessment System (NEAS), Islamabad (2010-2012)</li>
                    <li>Assistant Professor - Federal College of Education, Islamabad (2008-2010)</li>
                    <li>Assistant Professor (Pedagogy) - National Institute of Science and Technical Education, Islamabad (2005-2008)</li>
                    <li>Assistant Professor - Federal College of Education, Islamabad (2000-2005)</li>
                    <li>Lecturer (Education) - Federal College of Education, Islamabad (1988-2000)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Ph.D. Thesis: "Factors affecting Performance of Polytechnic Teachers and their continuation in Teaching Profession in Pakistan"</li>
                    <li>Published 25+ research papers in national and international journals</li>
                    <li>Recipient of Distinguished Leader US Alumni Award 2015</li>
                    <li>Extensive experience in curriculum development and educational assessment</li>
                    <li>Developed Single National Curriculum (Pre Primary-Grade VIII)</li>
                    <li>Extensive training experience with various national and international organizations</li>
                    <li>Specialization in Assessment and Evaluation, Teacher Education, and Curriculum Development</li>
                    <li>International training experience from University of Melbourne, Australia</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
     <div id="div79" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dummy.webp" alt="Prof. Dr. Samia Dogar" class="profile-image">
        <div class="profile-basic-info">
            <h1>Prof. Dr. Samia Dogar</h1>
            <div class="position">Adjunct Faculty</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Adjunct Faculty</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>Educational qualifications</td>
                        <td>to be added</td>
                        <td>to be added</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
<div id="div80" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Basharat2.webp" alt="Dr. Muhammad Basharat" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Muhammad Basharat</h1>
            <div class="position">Assistant Professor (Education)</div>
            <p>Department of Education</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor (Education)</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Email:</div> -->
                    <!-- <div class="info-content">basharat.ch86@yahoo.com</div> -->
                </div>
               
                <div class="info-item">
                    <div class="info-label">Current Position:</div>
                    <div class="info-content">Secondary School Teacher, Federal Directorate of Education</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Address:</div> -->
                    <!-- <div class="info-content">Flat No. 08, Block No. 151, CAT-III, Sector G-11/4, Islamabad</div> -->
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>Allama Iqbal Open University, Islamabad</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.Phil. (Education)</td>
                        <td>Allama Iqbal Open University, Islamabad</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.Ed. (Education)</td>
                        <td>Allama Iqbal Open University, Islamabad</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.A. (English)</td>
                        <td>Federal Urdu University, Islamabad</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.A. (Urdu)</td>
                        <td>Balochistan University, Quetta</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.A. (Islamiyat)</td>
                        <td>Baha-Ud-Din Zakariya University, Multan</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Assistant Professor (Education) - NTI (Sarhad University Study Centre), Islamabad (2009 - Present)</li>
                    <li>Secondary School Teacher - Islamabad Model School for Boys, G-10/3, Islamabad (Current)</li>
                    <li>Resource Person - Tameer-e-Millat Institute of Education, Fateh Jang, Attock</li>
                    <li>Tutor & Resource Person - Allama Iqbal Open University, Islamabad (1999 - Present)</li>
                    <li>Controller of Examination - Islamabad Model College for Boys, I-10/1, Islamabad (Former)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Published research articles in national and international journals</li>
                    <li>Presented papers at international conferences including Asian Conference on Education 2011 in Japan</li>
                    <li>Deputy Editor of Hope Journal of Research</li>
                    <li>Member of Advisory Board, Pakistan Education Review</li>
                    <li>Member of Review Committee, International Journal of Social Sciences</li>
                    <li>Specialization in Teacher Education and Educational Management</li>
                    <li>Extensive experience in teacher training and educational workshops</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
 <div id="div81" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Shumaila Malik2.webp" alt="Dr. Shumaila Malik" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Shumaila Malik</h1>
            <div class="position">Controller of Examinations / Assistant Professor</div>
            <p>Department of Business Administration</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Controller of Examinations / Assistant Professor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email:</div>
                    <div class="info-content">shumaila@northern.edu.pk</div>
                </div>
             
                <div class="info-item">
                    <div class="info-label">Current Role:</div>
                    <div class="info-content">Controller of Examinations, Northern University</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Address:</div> -->
                    <!-- <div class="info-content">House# 55/c, AC Colony no.2 Nowshera</div> -->
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>Northern University, Nowshera</td>
                        <td>2025</td>
                    </tr>
                    <tr>
                        <td>M.S. (Education)</td>
                        <td>Northern University, Nowshera</td>
                        <td>2016</td>
                    </tr>
                    <tr>
                        <td>M.S. (Business Administration - HR)</td>
                        <td>Northern University, Nowshera</td>
                        <td>2014</td>
                    </tr>
                    <tr>
                        <td>Master of Education</td>
                        <td>Northern University, Nowshera</td>
                        <td>2011</td>
                    </tr>
                    <tr>
                        <td>M.B.A.</td>
                        <td>Northern University, Nowshera</td>
                        <td>2010</td>
                    </tr>
                    <tr>
                        <td>B.Ed.</td>
                        <td>University of Peshawar</td>
                        <td>2010</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Controller of Examinations - Northern University, Nowshera (April 2024 - Present)</li>
                    <li>Controller of Examinations (A) - Northern University, Nowshera (September 2022 - March 2024)</li>
                    <li>Additional Controller of Examinations - Northern University, Nowshera (April 2021 - September 2022)</li>
                    <li>Assistant Professor, Business Administration - Northern University, Nowshera (2016 - Present)</li>
                    <li>Head of Department, Business Administration - Northern University, Nowshera (2016 - 2020)</li>
                    <li>Lecturer, Business Administration - Northern University, Nowshera (2011 - 2015)</li>
                    <li>Teacher - Army Public School & College, Nowshera Cantt (2007 - 2011)</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Published 10+ research papers in national and international journals</li>
                    <li>Ph.D. in Education with 3.88 GPA from Northern University</li>
                    <li>Chairperson - Women Empowerment Society, Northern University</li>
                    <li>Member of multiple university committees including Standing Inquiry Committee against Sexual Harassment</li>
                    <li>Extensive experience in teaching Business Administration courses</li>
                    <li>Participated in numerous professional development trainings and seminars</li>
                    <li>Active in career counseling and student empowerment initiatives</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>
<div id="div82" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Noor Muhammad2.webp" alt="Dr. Noor Muhammad" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Noor Muhammad</h1>
            <div class="position">Adjunct Faculty (Education)</div>
            <p>Department of Education</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Adjunct Faculty (Education)</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email:</div>
                    <div class="info-content">noor.muhammad@northern.edu.pk</div>
                </div>
              
                <div class="info-item">
                    <div class="info-label">Experience:</div>
                    <div class="info-content">10+ Years Teaching Experience</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Address:</div> -->
                    <!-- <div class="info-content">Marwat Flat No.4, 91 The Mall, Nowshera Cantt</div> -->
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>Northern University, Nowshera</td>
                        <td>2023</td>
                    </tr>
                    <tr>
                        <td>M.S. (Education)</td>
                        <td>Northern University, Nowshera</td>
                        <td>2015</td>
                    </tr>
                    <tr>
                        <td>M.Sc. (Economics)</td>
                        <td>University of Peshawar</td>
                        <td>2009</td>
                    </tr>
                    <tr>
                        <td>M.A. (Political Science)</td>
                        <td>University of Peshawar</td>
                        <td>2006</td>
                    </tr>
                    <tr>
                        <td>B.Ed.</td>
                        <td>Allama Iqbal Open University, Islamabad</td>
                        <td>1996</td>
                    </tr>
                    <tr>
                        <td>B.Sc.</td>
                        <td>University of Peshawar</td>
                        <td>1993</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Adjunct Faculty - Northern University, Nowshera</li>
                    <li>10+ years of teaching experience in education</li>
                    <li>Teaching courses at M.Phil/Ph.D. level including:
                        <ul>
                            <li>Testing, Measurement and Assessment in Education</li>
                            <li>Education Policy Planning and Implementation</li>
                            <li>Curriculum Process, Issues and Problems</li>
                            <li>Qualitative and Quantitative Research</li>
                            <li>Education Planning and Management</li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Published 15+ research papers in national and international journals</li>
                    <li>Supervising 4 research scholars (M.Phil and Ph.D.)</li>
                    <li>Ph.D. in Education from Northern University</li>
                    <li>Active researcher in educational psychology, spatial abilities, and teaching methodologies</li>
                    <li>Participated in multiple international conferences including ICORE Lahore 2024</li>
                    <li>Research interests include educational technology, spatial abilities, and student engagement</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
<div id="div83" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Shuaib sb.webp" alt="Dr. Muhammad Shuaib" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Muhammad Shuaib</h1>
            <div class="position">Adjunct Faculty (Education)</div>
            <p>Department of Education</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Adjunct Faculty (Education)</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Email:</div> -->
                    <!-- <div class="info-content">dr.shuaib1983@gmail.com</div> -->
                </div>
              
                <div class="info-item">
                    <div class="info-label">Current Position:</div>
                    <div class="info-content">Subject Specialist (English), Elementary and Secondary Education Department KPK</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Address:</div> -->
                    <!-- <div class="info-content">Village: Alladher, P/O: Tordher, Tehsil: Lahore, KPK, Swabi</div> -->
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (Education)</td>
                        <td>Northern University, Nowshera</td>
                        <td>2016</td>
                    </tr>
                    <tr>
                        <td>M.Ed.</td>
                        <td>Northern University, Nowshera</td>
                        <td>2009</td>
                    </tr>
                    <tr>
                        <td>B.Ed.</td>
                        <td>University of Peshawar</td>
                        <td>2008</td>
                    </tr>
                    <tr>
                        <td>M.A. (English)</td>
                        <td>University of Malakand, KPK</td>
                        <td>2007</td>
                    </tr>
                    <tr>
                        <td>B.A.</td>
                        <td>University of Peshawar</td>
                        <td>2004</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Subject Specialist (English) - Elementary and Secondary Education Department KPK (Current)</li>
                    <li>Assistant Professor - Department of Education, Northern University (2016-2019)</li>
                    <li>Lecturer - Department of Education, Northern University (2011-2016)</li>
                    <li>Supervised 7 M.Phil students</li>
                    <li>Member and Secretary of Board of Faculty of Arts and Social Sciences, Northern University</li>
                    <li>Member of Students Assessment Committee, Northern University</li>
                    <li>Focal Person for Education Department with Quality Enhancement Cell, Northern University</li>
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Published research papers in national and international journals</li>
                    <li>Ph.D. in Education from Northern University</li>
                    <li>Extensive training experience as Master Trainer for British Council programs</li>
                    <li>Participated in Enhancing Research Competency program by USAID</li>
                    <li>Attended 20th National Research Conference in Islamabad</li>
                    <li>Specialization in English language teaching and educational research</li>
                    <li>Experience in teacher training and educational workshops</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

<style>
.content-div {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    display: flex;
    margin-bottom: 30px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 20px;
}

.profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 30px;
    border: 3px solid #2c3e50;
}

.profile-basic-info h1 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 2.2em;
}

.position {
    font-weight: bold;
    font-size: 1.2em;
    color: #3498db;
    margin-bottom: 10px;
}

.main-content {
    display: flex;
    gap: 30px;
}

.sidebar {
    flex: 1;
}

.content {
    flex: 2;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content {
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #2c3e50;
}

tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-image {
        margin-right: 0;
        margin-bottom: 20px;
    }
    
    .main-content {
        flex-direction: column;
    }
}
</style>
 <div id="div84" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Muhammad Rauf2.webp" alt="Muhammad Rauf" class="profile-image">
        <div class="profile-basic-info">
            <h1>Muhammad Rauf</h1>
            <div class="position">Office Assistant</div>
            <p>Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Office Assistant</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Address:</div>
                    <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>Muhammad Rauf is currently serving as an Office Assistant. He is based in Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan.</p>
            </div>

            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>–</td>
                        <td>–</td>
                        <td>–</td>
                        <td>–</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>

 <div id="div85" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/iftikhar.webp" alt="Dr. Iftikhar Alam" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Iftikhar Alam</h1>
            <div class="position">HoD PhD English / Assistant Professor</div>
            <p>Department of English, Faculty of Arts & Humanities</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">HoD PhD English / Assistant Professor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of English</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Arts & Humanities</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>Dr. Iftikhar Alam is serving as HoD PhD English and Assistant Professor in the Department of English, Faculty of Arts & Humanities.</p>
            </div>

            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>English (Applied Linguistics)</td>
                        <td>University of Science & Technology</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>Master</td>
                        <td>TEFL (Teaching English as a Foreign Language)</td>
                        <td>Allama Iqbal Open University</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>Master of Education</td>
                        <td>Teacher Education</td>
                        <td>Allama Iqbal Open University</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>Bachelor of Arts</td>
                        <td>English</td>
                        <td>Govt. Post Graduate College, Karak</td>
                        <td>–</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University - Department of English | All Rights Reserved</p>
    </footer>
</div>

     <div  id="div86" class="  content-div">
        <div class="profile-header">
            <img src="assets/img/faculty/Dummy.webp" alt="Dr. Muhammad Asif Javed" class="profile-image">
            <div class="profile-basic-info">
                <h1>Prof. Dr. E. J. Mall</h1>
                <div class="pronouns">(She/her)</div>
                <div class="position"> Professor</div>
                <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>asif.javed@math.uol.edu.pk</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>rana_asif.jiui@yahoo.com</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>03345372531</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>Ground floor Department of Mathematics, Stone ware Block</div>
                    </div>
                </div>
                
                <div class="social-links">
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-researchgate"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-google-scholar"></i></a>
                </div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="sidebar">
                <div class="section">
                    <h2>Quick Info</h2>
                    
                    <div class="info-item">
                        <div class="info-label">Department:</div>
                        <div class="info-content">Department of Physical Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Faculty:</div>
                        <div class="info-content">Faculty of Physical & Biological Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Position:</div>
                        <div class="info-content">Associate Professor & Chairperson</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Office Location:</div>
                        <div class="info-content">Ground floor, Department of Mathematics</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Student Advising:</div>
                        <div class="advising-schedule">
                            <div class="day-schedule">
                                <span>Monday - Friday</span>
                                <span>9:00 AM - 4:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>Research Keywords</h2>
                    <div class="keywords">
                        <span class="keyword">Blood Flow problems</span>
                        <span class="keyword">Polymer Processing</span>
                        <span class="keyword">Newtonian fluids</span>
                        <span class="keyword">Non-Newtonian fluids</span>
                        <span class="keyword">Fluid mechanics</span>
                        <span class="keyword">Heat transfer analysis</span>
                        <span class="keyword">Numerical Analysis</span>
                    </div>
                </div>
            </div>
            
            <div class="content">
                <div class="section">
                    <h2>Biography</h2>
                    <p>Dr. Muhammad Asif Javed is an Associate Professor and Chairperson of the Department of Mathematics at The University of Chenab, Gujrat. He has completed his M.Phil. and Ph.D. degrees from the International Islamic University, Islamabad, Pakistan in the field of Fluid Mechanics. He also received a fully funded indigenous scholarship from the Higher Education Commission (HEC) Pakistan during his Ph.D.</p>
                    
                    <p>He has 20 publications in HEC recognized journals with impact factors. His career started at the University of Lahore where he served as an Assistant Professor. His core areas of interest are fluid mechanics, polymer processing flows, heat transfer analysis, as well as blood flow problems. Along with his extensive experience in teaching mathematics courses, he also has vast experience in supervising research students at the M.Phil level.</p>
                </div>
                
                <div class="section">
                    <h2>Academic Appointments</h2>
                    <table>
                        <tr>
                            <th>Designation</th>
                            <th>Institution</th>
                            <th>Duration</th>
                        </tr>
                        <tr>
                            <td>Associate Professor & Chairperson</td>
                            <td>The University of Chenab, Gujrat, Pakistan</td>
                            <td>1st May 2022 - Present</td>
                        </tr>
                        <tr>
                            <td>Assistant Professor</td>
                            <td>The University of Lahore, Gujrat Campus, Pakistan</td>
                            <td>21 August 2017 - 30 April 2022</td>
                        </tr>
                        <tr>
                            <td>Visiting Lecturer</td>
                            <td>International Islamic University, Islamabad, Pakistan</td>
                            <td>February 2015 – June 2016</td>
                        </tr>
                        <tr>
                            <td>Lecturer</td>
                            <td>Fazaia Inter College, Jinnah Camp, Rawalpindi</td>
                            <td>January 2012 – April 2016</td>
                        </tr>
                        <tr>
                            <td>Subject Teacher</td>
                            <td>Fauji Foundation Model School, Faisalabad</td>
                            <td>January 2008 – May 2009</td>
                        </tr>
                    </table>
                </div>
                
                <div class="section">
                    <h2>Teaching & Research</h2>
                    
                    <h3>Teaching Interests</h3>
                    <p>Applied Mathematics courses of BS and M.Phil programs</p>
                    
                    <h3>Research Interests</h3>
                    <p>Fluid Mechanics, Numerical Analysis, Polymer Processing Flows, Heat Transfer Analysis, Blood Flow Problems</p>
                    
                    <h3>Fields of Research (FoR)</h3>
                    <p>Fluid Mechanics, Numerical Analysis</p>
                </div>
                
                <div class="section">
                    <h2>Education</h2>
                    <table>
                        <tr>
                            <th>Degree</th>
                            <th>Field</th>
                            <th>Institution</th>
                            <th>Year</th>
                        </tr>
                        <tr>
                            <td>Ph.D.</td>
                            <td>Fluid Mechanics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2017</td>
                        </tr>
                        <tr>
                            <td>M.Phil.</td>
                            <td>Mathematics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2012</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <footer>
            <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
        </footer>
    </div>
   <div id="div87" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/nawazz.webp" alt="Dr. Muhammad Nawaz" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Muhammad Nawaz</h1>
            <div class="position">Associate Professor</div>
            <p>Department of English, Faculty of Arts & Humanities</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Associate Professor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of English</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Arts & Humanities</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>He is serving as Associate Professor in the Department of English, Faculty of Arts & Humanities.</p>
            </div>

            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>English</td>
                        <td>Imperial University</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>M.Phil.</td>
                        <td>English</td>
                        <td>Riphah International University, Lahore</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>M.A.</td>
                        <td>English</td>
                        <td>NUML University</td>
                        <td>–</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University - Department of English | All Rights Reserved</p>
    </footer>
</div>

    <div  id="div88" class="  content-div">
        <div class="profile-header">
            <img src="assets/img/faculty/irfan.webp"  alt="Dr. Muhammad Asif Javed" class="profile-image">
            <div class="profile-basic-info">
                <h1>Dr. Irfan Asghar</h1>
                <div class="pronouns">(She/her)</div>
                <div class="position">Associate Professor</div>
                <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>asif.javed@math.uol.edu.pk</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>rana_asif.jiui@yahoo.com</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>03345372531</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>Ground floor Department of Mathematics, Stone ware Block</div>
                    </div>
                </div>
                
                <div class="social-links">
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-researchgate"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-google-scholar"></i></a>
                </div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="sidebar">
                <div class="section">
                    <h2>Quick Info</h2>
                    
                    <div class="info-item">
                        <div class="info-label">Department:</div>
                        <div class="info-content">Department of Physical Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Faculty:</div>
                        <div class="info-content">Faculty of Physical & Biological Sciences</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Position:</div>
                        <div class="info-content">Associate Professor & Chairperson</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Office Location:</div>
                        <div class="info-content">Ground floor, Department of Mathematics</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Student Advising:</div>
                        <div class="advising-schedule">
                            <div class="day-schedule">
                                <span>Monday - Friday</span>
                                <span>9:00 AM - 4:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>Research Keywords</h2>
                    <div class="keywords">
                        <span class="keyword">Blood Flow problems</span>
                        <span class="keyword">Polymer Processing</span>
                        <span class="keyword">Newtonian fluids</span>
                        <span class="keyword">Non-Newtonian fluids</span>
                        <span class="keyword">Fluid mechanics</span>
                        <span class="keyword">Heat transfer analysis</span>
                        <span class="keyword">Numerical Analysis</span>
                    </div>
                </div>
            </div>
            
            <div class="content">
                <div class="section">
                    <h2>Biography</h2>
                    <p>Dr. Muhammad Asif Javed is an Associate Professor and Chairperson of the Department of Mathematics at The University of Chenab, Gujrat. He has completed his M.Phil. and Ph.D. degrees from the International Islamic University, Islamabad, Pakistan in the field of Fluid Mechanics. He also received a fully funded indigenous scholarship from the Higher Education Commission (HEC) Pakistan during his Ph.D.</p>
                    
                    <p>He has 20 publications in HEC recognized journals with impact factors. His career started at the University of Lahore where he served as an Assistant Professor. His core areas of interest are fluid mechanics, polymer processing flows, heat transfer analysis, as well as blood flow problems. Along with his extensive experience in teaching mathematics courses, he also has vast experience in supervising research students at the M.Phil level.</p>
                </div>
                
                <div class="section">
                    <h2>Academic Appointments</h2>
                    <table>
                        <tr>
                            <th>Designation</th>
                            <th>Institution</th>
                            <th>Duration</th>
                        </tr>
                        <tr>
                            <td>Associate Professor & Chairperson</td>
                            <td>The University of Chenab, Gujrat, Pakistan</td>
                            <td>1st May 2022 - Present</td>
                        </tr>
                        <tr>
                            <td>Assistant Professor</td>
                            <td>The University of Lahore, Gujrat Campus, Pakistan</td>
                            <td>21 August 2017 - 30 April 2022</td>
                        </tr>
                        <tr>
                            <td>Visiting Lecturer</td>
                            <td>International Islamic University, Islamabad, Pakistan</td>
                            <td>February 2015 – June 2016</td>
                        </tr>
                        <tr>
                            <td>Lecturer</td>
                            <td>Fazaia Inter College, Jinnah Camp, Rawalpindi</td>
                            <td>January 2012 – April 2016</td>
                        </tr>
                        <tr>
                            <td>Subject Teacher</td>
                            <td>Fauji Foundation Model School, Faisalabad</td>
                            <td>January 2008 – May 2009</td>
                        </tr>
                    </table>
                </div>
                
                <div class="section">
                    <h2>Teaching & Research</h2>
                    
                    <h3>Teaching Interests</h3>
                    <p>Applied Mathematics courses of BS and M.Phil programs</p>
                    
                    <h3>Research Interests</h3>
                    <p>Fluid Mechanics, Numerical Analysis, Polymer Processing Flows, Heat Transfer Analysis, Blood Flow Problems</p>
                    
                    <h3>Fields of Research (FoR)</h3>
                    <p>Fluid Mechanics, Numerical Analysis</p>
                </div>
                
                <div class="section">
                    <h2>Education</h2>
                    <table>
                        <tr>
                            <th>Degree</th>
                            <th>Field</th>
                            <th>Institution</th>
                            <th>Year</th>
                        </tr>
                        <tr>
                            <td>Ph.D.</td>
                            <td>Fluid Mechanics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2017</td>
                        </tr>
                        <tr>
                            <td>M.Phil.</td>
                            <td>Mathematics</td>
                            <td>International Islamic University, Islamabad</td>
                            <td>2012</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <footer>
            <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
        </footer>
    </div>
    <div id="div89" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dr. Muhammad Khan2.webp" alt="Dr. Muhammad Khan" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Muhammad Khan</h1>
            <div class="position">Assistant Professor</div>
            <p>Department of English, Faculty of Arts & Humanities</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of English</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Arts & Humanities</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>She  is currently serving as an Assistant Professor in the Department of English, Faculty of Arts & Humanities. His academic background and research are rooted in English literature and language studies.</p>
            </div>

            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>English</td>
                        <td>NUML University</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>M.Phil.</td>
                        <td>English</td>
                        <td>NUML University</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>M.A.</td>
                        <td>English</td>
                        <td>University of the Punjab</td>
                        <td>–</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>



    <footer>
        <p>© 2023 Northern University - Department of English | All Rights Reserved</p>
    </footer>
</div>

  <div id="div90" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/mehwish.webp" alt="Dr. Mehwish Shamim" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Mehwish Shamim</h1>
            <div class="pronouns">(She/Her)</div>
            <div class="position">Assistant Professor</div>
            <p>Department of English, Faculty of Arts & Humanities</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of English</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Arts & Humanities</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>She is serving as an Assistant Professor in the Department of English, Faculty of Arts & Humanities. Her academic journey spans multiple specializations in English Linguistics, TEFL, and English Literature, with a strong foundation in both research and teaching.</p>
            </div>

            <div class="section">
                <h2>Academic Appointments</h2>
                <table>
                    <tr>
                        <th>Designation</th>
                        <th>Institution</th>
                        <th>Duration</th>
                    </tr>
                    <tr>
                        <td>Assistant Professor</td>
                        <td>Northern University</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>Lecturer</td>
                        <td>–</td>
                        <td>–</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>English Linguistics</td>
                        <td>Air University, Islamabad</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>M.Phil.</td>
                        <td>English Linguistics</td>
                        <td>NCBA&E, Bahawalpur</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>M.A.</td>
                        <td>English</td>
                        <td>Islamia University, Bahawalpur</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>M.A.</td>
                        <td>TEFL</td>
                        <td>AIOU</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>B.A.</td>
                        <td>–</td>
                        <td>Islamia University, Bahawalpur</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>B.Ed</td>
                        <td>–</td>
                        <td>Islamia University, Bahawalpur</td>
                        <td>–</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University - Department of English | All Rights Reserved</p>
    </footer>
</div>

   <div id="div91" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dummy.webp" alt="Dr. Abdul Qayyum Sahar" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Abdul Qayyum Sahar</h1>
            <div class="position">Adjunct Faculty</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Adjunct Faculty</div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>
  <div id="div92" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Syed Ikram ul Haq.webp" alt="Syed Ikram ul Haq" class="profile-image">
        <div class="profile-basic-info">
            <h1>Syed Ikram ul Haq</h1>
            <div class="position">Assistant Professor</div>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. (In Progress)</td>
                        <td>Qurtuba University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.Phil. English</td>
                        <td>Qurtuba University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>MA English</td>
                        <td>University of Peshawar</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>BA</td>
                        <td>University of Peshawar</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>



<div id="div93" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dr Khalid Zaman.webp" alt="Khalid Mehmood Zaman" class="profile-image">
        <div class="profile-basic-info">
            <h1>Khalid Mehmood Zaman</h1>
            <div class="position">Assistant Professor</div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>M.Phil. English</td>
                        <td>University of Lahore</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>MA English</td>
                        <td>Islamia University Bahawalpur</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>

    <div id="div94" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Sir Saead ur rehman-3.webp" alt="Saeed ur Rehman" class="profile-image">
        <div class="profile-basic-info">
            <h1>Saeed ur Rehman</h1>
            <div class="position">Lecturer</div>
            <p>Department of English</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
             
          
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of English</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. English (In Progress)</td>
                        <td>Qurtuba University</td>
                        <td>In Progress</td>
                    </tr>
                    <tr>
                        <td>M.Phil. English Literature</td>
                        <td>Qurtuba University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>PGD (TEFL)</td>
                        <td>NUML University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>B.A. English (Advance)</td>
                        <td>University of Peshawar</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Lecturer - Department of English, Northern University</li>
                    <!-- Add other work experience here when available -->
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Specialization in English Literature and TEFL</li>
                    <li>Currently pursuing Ph.D. in English</li>
                    <li>Advanced studies in English language and literature</li>
                    <!-- Add other achievements here when available -->
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>
    <div id="div105" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Maratab ali-4.webp" alt="Maratab Ali" class="profile-image">
        <div class="profile-basic-info">
            <h1>Maratab Ali</h1>
            <div class="position">HoD English / Assistant Professor</div>
            <p>Department of English, Faculty of Arts & Humanities</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">HoD English / Assistant Professor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of English</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Arts & Humanities</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>He is serving as HoD English and Assistant Professor in the Department of English, Faculty of Arts & Humanities.</p>
            </div>

            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>M.Phil.</td>
                        <td>English</td>
                        <td>LEADS University, Lahore</td>
                        <td>–</td>
                    </tr>
                    <tr>
                        <td>M.A.</td>
                        <td>English</td>
                        <td>University of Sargodha</td>
                        <td>–</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University - Department of English | All Rights Reserved</p>
    </footer>
</div>

   <div id="div95" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Omaima.webp" alt="Omaima Salar" class="profile-image">
        <div class="profile-basic-info">
            <h1>Omaima Salar</h1>
            <div class="position">Junior Lecturer / Receptionist</div>
            <p>Department of [Department Name]</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Junior Lecturer / Receptionist</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email:</div>
                    <div class="info-content">[Email Address]</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phone:</div>
                    <div class="info-content">[Phone Number]</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">[Department Name]</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>M.Phil.</td>
                        <td>Northern University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>B.S.</td>
                        <td>Malakand University</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Junior Lecturer / Receptionist - Northern University</li>
                    <!-- Add other work experience here when available -->
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>M.Phil. degree from Northern University</li>
                    <li>Bachelor's degree from Malakand University</li>
                    <li>Dual role as Junior Lecturer and Receptionist</li>
                    <!-- Add other achievements here when available -->
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>
   <div id="div96" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/ihsan.webp" alt="Ihsan Ul Mulk" class="profile-image">
        <div class="profile-basic-info">
            <h1>Ihsan Ul Mulk</h1>
            <div class="position">Office Assistant</div>
            <p>Administrative Staff</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Office Assistant</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email:</div>
                    <div class="info-content">[Email Address]</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phone:</div>
                    <div class="info-content">[Phone Number]</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Administration</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>M.A. Islamic Studies</td>
                        <td>Abdul Wali Khan University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>B.A. Arts</td>
                        <td>Abdul Wali Khan University</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Office Assistant - Northern University</li>
                    <!-- Add other work experience here when available -->
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Master's degree in Islamic Studies from Abdul Wali Khan University</li>
                    <li>Bachelor's degree in Arts from Abdul Wali Khan University</li>
                    <li>Administrative support professional</li>
                    <!-- Add other achievements here when available -->
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>
  <div id="div97" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dummy.webp" alt="Dr. Junaid Ali Khattak" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Junaid Ali Khattak</h1>
            <div class="position">Assistant Professor</div>
            <p>Department of [Department Name]</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email:</div>
                    <div class="info-content">[Email Address]</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phone:</div>
                    <div class="info-content">[Phone Number]</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">[Department Name]</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>[University Name]</td>
                        <td>-</td>
                    </tr>
                    <!-- Add other degrees when information is available -->
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Assistant Professor - Northern University</li>
                    <!-- Add other work experience here when available -->
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Doctoral degree holder</li>
                    <li>Assistant Professor at Northern University</li>
                    <!-- Add other achievements here when available -->
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>
<div id="div98" class="content-div">
    
        
    <div class="profile-header">
        <img src="assets/img/faculty/Mohsin Raza.webp" alt="Dr. Mohsin Raza" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Mohsin Raza</h1>
            <div class="position">Rector / Dean FAS & FS / Associate Professor</div>

            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>mohsin@northern.edu.pk</div> <!-- Email not provided in CV -->
                </div>
             
                <div class="contact-item">
                    <i class="fas fa-calendar-alt"></i>
                    <div class="hours">
  <div class="day">FRIDAY <span class="time">10:30 - 4:30PM</span></div>
  <div class="day">SUNDAY <span class="time">10:30 - 4:30PM</span></div>
</div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>

                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Rector / Dean FAS & FS / Associate Professor</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Experience:</div>
                    <div class="info-content">8.5 years</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Supervision:</div>
                    <div class="info-content">27 MPhil Students (2013–2024)</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Marital Status:</div>
                    <div class="info-content">Married</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Religion:</div>
                    <div class="info-content">Islam</div>
                </div>

             

                <div class="info-item">
                    <div class="info-label">Nationality:</div>
                    <div class="info-content">Pakistani</div>
                </div>

                <div class="info-item">
                    <!-- <div class="info-label">Address:</div> -->
                    <div class="info-content">
                      
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content">

            <!-- Education -->
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                    </tr>
                    <tr>
                        <td>B.S.</td>
                        <td>Mathematics</td>
                        <td>—</td> <!-- BS institution not listed in CV -->
                    </tr>
                    <tr>
                        <td>M.Phil.</td>
                        <td>Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>Mathematics (Fluid Mechanics)</td>
                        <td>International Islamic University, Islamabad</td>
                    </tr>
                </table>
            </div>

            <!-- Experience -->
            <div class="section">
                <h2>Experience</h2>
                <p>8.5 years of teaching and research experience in Mathematics and Applied Sciences.</p>
            </div>

            <!-- Research Interests -->
            <div class="section">
                <h2>Research Interests</h2>
                <p>
                    Newtonian & Non-Newtonian Fluids, Peristaltic Flows, Flows in Arteries,  
                    Flows in Porous Medium, Magnetohydrodynamic Flows, Unsteady Flows,  
                    Micropolar Fluids, Homotopy Analysis Method
                </p>
            </div>

            <!-- Supervision -->
            <div class="section">
                <h2>Supervision</h2>
                <p>27 MPhil Students supervised from 2013 to 2024.</p>
            </div>

            <!-- Honors & Awards -->
            <div class="section">
                <h2>Honors & Awards</h2>
                <p>—</p>
            </div>

            <!-- Memberships -->
            <div class="section">
                <h2>Memberships</h2>
                <p>Graduate Students, Post-doc students, Undergraduate students, Honors students</p>
            </div>

            <!-- Publications -->
            <div class="section">
                <h2>Publications</h2>
                <ol>
                    <li>Anti-bacterial applications for new thermal conductivity model in arteries with CNT suspended nanofluid, J. Mech. Med. Biol. (2016).</li>
                    <li>CNT suspended CuO+ H2O nanofluid and energy analysis for the peristaltic flow in a permeable channel, Alexandria Eng. J. (2015).</li>
                    <li>Copper oxide nanoparticles analysis with water as base fluid for peristaltic flow in permeable tube with heat transfer, Comput. Methods Programs Biomed. (2016).</li>
                    <li>Effects of different shapes of nanoparticles on peristaltic flow of MHD nanofluids in an asymmetric channel, J. Therm. Anal. Calorim.</li>
                    <li>Endoscopic Effects with Entropy Generation Analysis in Peristalsis, J. Appl. Fluid Mech. (2016).</li>
                    <li>Impulsion of induced magnetic field for Brownian motion of nanoparticles in peristalsis, Appl. Nanosci. (2016).</li>
                    <li>Influence of heat generation and heat flux on peristaltic flow with interacting nanoparticles, Eur. Phys. J. Plus (2014).</li>
                    <li>Influence of induced magnetic field and heat flux with CNT suspension for peristaltic flow, J. Magn. Magn. Mater. (2015).</li>
                    <li>Interaction of nanoparticles in peristaltic flow with induced magnetic field, Eur. Phys. J. Plus (2014).</li>
                    <li>Peristaltic flow with thermal conductivity of H2O+ Cu nanofluid and entropy generation, Results Phys. (2015).</li>
                    <li>Series solutions of non-Newtonian nanofluids with Reynolds’ and Vogel’s models via Homotopy Analysis Method, Math. Comput. Model. (2012).</li>
                    <li>Study of magnetic and heat transfer on the peristaltic transport of a fractional second grade fluid, Eng. Sci. Technol. Int. J. (2015).</li>
                    <li>Study of peristaltic flow of nanofluid with entropy generation in porous medium, J. Porous Media (2017).</li>
                    <li>Heat transfer enhancement by CNTs in peristaltic flow under induced magnetic field, J. Therm. Anal. Calorim. (2020).</li>
                    <li>Shape effects on peristaltic flow of MHD nanofluid containing Cu–H2O (Submitted).</li>
                    <li>MHD rheological study of visco-elastic non-Newtonian Jeffrey fluid model (Submitted).</li>
                    <li>MHD flow study of viscous fluid through a complex wavy curved surface (Accepted, 2021).</li>
                    <li>Double diffusive convection and Hall Effect in creeping flow of viscous nanofluid, Comput. Methods Biomech. Biomed. Eng. (2021).</li>
                </ol>
            </div>
        </div>
    </div>
    </div>



   <div id="div99" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/DrKhurramJ.webp" alt="Dr. Khurram Javid" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Khurram Javid</h1>
            <div class="pronouns">(he/him)</div>
            <div class="position">Director Advanced Studies & Research, Associate Professor & Head of Mathematics Department</div>
            <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>khurram@northern.edu.pk</div>
                </div>
             
                <div class="contact-item">
                    <!-- <i class="fas fa-map-marker-alt"></i> -->
                    <!-- <div>House # 314, Park Road, Sector-B Extension, Safari homes, Phase-8, Bahria Town, Rawalpindi</div> -->
                </div>
            </div>
            
            <div class="social-links">
                <a href="https://scholar.google.com/citations?hl=en&user=DDjOkDOAAAAJ" class="social-icon" target="_blank"><i class="fab fa-google-scholar"></i></a>
                <a href="https://www.researchgate.net/profile/Khurram-Javid-3" class="social-icon" target="_blank"><i class="fab fa-researchgate"></i></a>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Physical & Biological Sciences</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Director AS&R, Associate Professor & HOD</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">HEC Status:</div>
                    <div class="info-content">HEC Approved Supervisor</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Student Advising:</div>
                    <div class="advising-schedule">
                        <div class="day-schedule">
                            <span>Monday - Friday</span>
                            <span>9:00 AM - 4:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Fluid Mechanics</span>
                    <span class="keyword">Bio-fluid Dynamics</span>
                    <span class="keyword">Numerical Analysis</span>
                    <span class="keyword">Non-Newtonian Fluids</span>
                    <span class="keyword">Peristaltic Transport</span>
                    <span class="keyword">Heat Transfer</span>
                    <span class="keyword">Nanofluids</span>
                    <span class="keyword">Magnetohydrodynamics</span>
                </div>
            </div>

            <div class="section">
                <h2>Technical Skills</h2>
                <div class="skills">
                    <div class="skill-category">
                        <h4>Programming Languages</h4>
                        <p>FORTRAN, MATHEMATICA, MATLAB</p>
                    </div>
                    <div class="skill-category">
                        <h4>Applications & Tools</h4>
                        <p>Microsoft Office, Scientific Work Place 5.5</p>
                    </div>
                    <div class="skill-category">
                        <h4>Communication</h4>
                        <p>Fluent in English and Urdu</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>He  is the Director of Advanced Studies & Research and Head of Mathematics Department at Northern University, Nowshera. He completed his Ph.D. in Applied Mathematics from International Islamic University, Islamabad with a perfect CGPA of 4.00/4.00.</p>
                
                <p>With excellent research potential and substantial background in fluid mechanics, bio-fluid dynamics, and numerical analysis, Dr. Javid has an impressive publication record with over 67 research articles in reputed international journals. He has successfully supervised 1 Ph.D. student and 38 M.S./M.Phil. students, with 7 M.Phil. and 2 Ph.D. students currently under his supervision.</p>
                
                <p>His research focuses on peristaltic transport of Newtonian and non-Newtonian fluids, bio-fluid dynamics, heat transfer analysis, and applications of nanofluids in biomedical engineering. He has received several awards including the HEC Scholarship during his Ph.D. and recognition as Best Researcher at Northern University.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <table>
                    <tr>
                        <th>Designation</th>
                        <th>Institution</th>
                        <th>Duration</th>
                    </tr>
                    <tr>
                        <td>Director Advanced Studies & Research</td>
                        <td>Northern University, Nowshera</td>
                        <td>2022 - Present</td>
                    </tr>
                    <tr>
                        <td>Head of Mathematics Department</td>
                        <td>Northern University, Nowshera</td>
                        <td>2019 - Present</td>
                    </tr>
                    <tr>
                        <td>Assistant Professor</td>
                        <td>Northern University, Nowshera</td>
                        <td>2016 - Present</td>
                    </tr>
                    <tr>
                        <td>Lecturer</td>
                        <td>Arid Agricultural University, Rawalpindi</td>
                        <td>2014 (One Semester)</td>
                    </tr>
                    <tr>
                        <td>Lecturer</td>
                        <td>Punjab Group of Colleges, Rawalpindi</td>
                        <td>2011 - 2014</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                        <th>Performance</th>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>Applied Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>2012-2016</td>
                        <td>CGPA: 4.00/4.00</td>
                    </tr>
                    <tr>
                        <td>M.S.</td>
                        <td>Applied Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>2009-2011</td>
                        <td>CGPA: 3.50/4.00</td>
                    </tr>
                    <tr>
                        <td>M.Sc.</td>
                        <td>Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>2006-2008</td>
                        <td>CGPA: 3.66/4.00</td>
                    </tr>
                    <tr>
                        <td>B.Sc.</td>
                        <td>Double Mathematics & Physics</td>
                        <td>Asghar Mall Degree College, Rawalpindi</td>
                        <td>2004-2006</td>
                        <td>1st Division</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Research Supervision</h2>
                
                <h3>Ph.D. Supervised (Completed: 1)</h3>
                <ul>
                    <li><strong>Muhammad Bilal</strong> (Completed: May 2024) - Non-Isothermal flows of nanofluids induced by sinusoidal deformation of the boundary</li>
                </ul>
                
                <h3>M.S./M.Phil. Supervised (Completed: 38)</h3>
                <p>Has successfully supervised 38 M.S./M.Phil. students with research topics primarily focused on fluid mechanics, peristaltic transport, nanofluids, and bio-fluid dynamics.</p>
                
                <h3>Current Research Students</h3>
                <ul>
                    <li>M.Phil.: 14 students (7 with approved synopsis, 7 without approved synopsis)</li>
                    <li>Ph.D.: 2 students (research continues without approved synopsis)</li>
                </ul>
            </div>
            
            <div class="section">
                <h2>Publications</h2>
                <p>Dr. Javid has an extensive publication record with <strong>67+ research articles</strong> in reputable international journals including:</p>
                <ul>
                    <li>Computer Methods and Programs in Biomedicine (IF: 3.632)</li>
                    <li>The European Physical Journal Plus (IF: 3.228)</li>
                    <li>International Journal of Heat and Mass Transfer (IF: 2.34)</li>
                    <li>Meccanica (IF: 1.98)</li>
                    <li>And many other high-impact factor journals</li>
                </ul>
                <p>Total Impact Factor: <strong>200+</strong></p>
                <p><a href="https://scholar.google.com/citations?hl=en&user=DDjOkDOAAAAJ" target="_blank">View Google Scholar Profile</a></p>
            </div>
            
            <div class="section">
                <h2>Awards & Honors</h2>
                <ul>
                    <li>Higher Education Commission (HEC) Scholarship during Ph.D. Studies (2013-2016)</li>
                    <li>Best Researcher in the University (2020-2021)</li>
                    <li>Published largest number of research articles in the university (2020-2021)</li>
                    <li>Produced largest number of research students in mathematics department (2020-2021)</li>
                </ul>
            </div>
            
            <div class="section">
                <h2>Seminars & Workshops Conducted</h2>
                <ul>
                    <li>Applications of Fluid Mechanics (Northern University, Nowshera - 2017)</li>
                    <li>Applications of Mathematics (Northern University, Nowshera - 2018)</li>
                    <li>Applications of Nano-technology (FG Girls Degree College, Nowshera - 2022)</li>
                    <li>Workshop on Teacher Training: How to write Synopsis and Thesis according to university guidelines (Northern University, Nowshera - 2024)</li>
                </ul>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2024 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>
 <div id="div100" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dr Asif.webp" alt="Dr. M Asif Javed" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. M Asif Javed</h1>
            <div class="position">Associate Professor</div>
            <p>Department of Mathematics</p>
        </div>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Associate Professor</div>
                </div>
                <div class="info-item">
                    <!-- <div class="info-label">Email:</div> -->
                    
                </div>
                <!-- <div class="info-item">
                    <div class="info-label">Phone:</div>
                    <div class="info-content">03345372531</div>
                </div> -->
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>Ph.D. Applied Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.Phil. Applied Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.Sc. Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>B.Sc. Mathematics</td>
                        <td>University of the Punjab</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <ul>
                    <li>Associate Professor - Department of Mathematics, Northern University</li>
                    <!-- Add other work experience here when available -->
                </ul>
            </div>

            <div class="section">
                <h2>Research & Achievements</h2>
                <ul>
                    <li>Ph.D. in Applied Mathematics from International Islamic University, Islamabad</li>
                    <li>M.Phil. in Applied Mathematics from International Islamic University, Islamabad</li>
                    <li>M.Sc. in Mathematics from International Islamic University, Islamabad</li>
                    <li>B.Sc. in Mathematics from University of the Punjab</li>
                    <li>Specialization in Applied Mathematics</li>
                    <!-- Add other achievements here when available -->
                </ul>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2023 Northern University | All Rights Reserved</p>
    </footer>
</div>
    <div id="div101" class="content-div">
    <div class="profile-header">
        <!-- Note: The image source remains, but ensure it is actually a picture of Dr. Sajjad -->
        <img src="assets/img/faculty/drsajjad.webp" alt="Dr. Muhammad Sajjad Ali Khan" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Muhammad Sajjad Ali Khan</h1>
            <div class="position">Assistant Professor</div>
            <p>Department of Mathematics</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <!-- <i class="fas fa-envelope"></i>
                    <div>dr.muhammadsajjad@kkkuk.edu.pk</div> -->
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-envelope"></i>
                    <div>sajjalalmath@yahoo.com</div> -->
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>+92-336-9107510</div>
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-map-marker-alt"></i> -->
                    <!-- <div>Department of Mathematics, Khushal Khan Khattak University, Karak, KPK, Pakistan</div> -->
                </div>
            </div>
            
            <div class="social-links">
                <!-- These links would need to be updated with his actual profiles -->
                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-researchgate"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-google-scholar"></i></a>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Physical & Biological Sciences</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Department of Mathematics, Main Block</div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Fuzzy Algebra</span>
                    <span class="keyword">Hyperalgebras</span>
                    <span class="keyword">Decision Making</span>
                    <span class="keyword">Hesitant Fuzzy Sets</span>
                    <span class="keyword">Aggregation Operators</span>
                    <span class="keyword">LA-semigroups</span>
                    <span class="keyword">Pythagorean Fuzzy Sets</span>
                </div>
            </div>

            <div class="section">
                <h2>Achievements</h2>
                <ul>
                    <li>Top 2% Scientist (Stanford/Elsevier) - 2021, 2022, 2024</li>
                    <li>Founder of the "Pythagorean Hesitant Fuzzy Set" concept</li>
                    <li>Cumulative Research Impact Factor: 106.511</li>
                </ul>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>He is an Assistant Professor in the Department of Mathematics. He earned his Ph.D. in Mathematics from Hazara University, Mansehra, where his thesis focused on "Pythagorean hesitant fuzzy sets and their application to group decision making problems." His research establishes him as a leading figure in the field of fuzzy mathematics and multi-criteria decision-making.</p>
                <p>With a prolific publication record of over 70 papers in prestigious international journals, Dr. Khan has been recognized as a Top 2% Scientist worldwide for three consecutive years. He has extensive experience in teaching a wide range of pure and applied mathematics courses and actively supervises both M.Phil and PhD students.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <table>
                    <tr>
                        <th>Designation</th>
                        <th>Institution</th>
                        <th>Duration</th>
                    </tr>
                    <tr>
                        <td>Visiting Lecturer</td>
                        <td>Khushal Khan Khattak University, Karak</td>
                        <td>May 2022 - Present</td>
                    </tr>
                    <tr>
                        <td>Assistant Professor (IPFP Fellow)</td>
                        <td>Khushal Khan Khattak University, Karak</td>
                        <td>May 2021 - May 2022</td>
                    </tr>
                    <tr>
                        <td>Lecturer</td>
                        <td>Institute of Numerical Science, KUST, Kohat</td>
                        <td>Feb 2020 - May 2021</td>
                    </tr>
                    <tr>
                        <td>Visiting Lecturer</td>
                        <td>G.P.G.C. Bannu & UST Bannu</td>
                        <td>Sep 2015 - Feb 2018</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Teaching & Research</h2>
                
                <h3>Teaching Interests</h3>
                <p>Linear Algebra, Group Theory, Ring Theory, Real & Functional Analysis, Set Theory & Mathematical Logic, Measure Theory, Differential Geometry.</p>
                
                <h3>Research Interests</h3>
                <p>Fuzzy Algebra, Hyperalgebras, LA-semigroups, LA-rings, LA-modules, Fuzzy decision making, Hesitant fuzzy sets, Aggregation operators.</p>
                
                <h3>Supervision</h3>
                <p><strong>PhD Students (Co-Supervisor):</strong> 3<br>
                   <strong>M.Phil Students (Co-Supervisor):</strong> 18<br>
                   <strong>BS Projects Supervised:</strong> 8 Groups
                </p>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                        <th>CGPA/%</th>
                    </tr>
                    <tr>
                        <td>Ph.D.</td>
                        <td>Mathematics</td>
                        <td>Hazara University, Mansehra</td>
                        <td>2018</td>
                        <td>3.7 CGPA</td>
                    </tr>
                    <tr>
                        <td>M.Phil.</td>
                        <td>Mathematics</td>
                        <td>Hazara University, Mansehra</td>
                        <td>-</td>
                        <td>3.4 CGPA</td>
                    </tr>
                    <tr>
                        <td>M.Sc.</td>
                        <td>Mathematics</td>
                        <td>University of Science & Tech, Bannu</td>
                        <td>-</td>
                        <td>83%</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>
        <div id="div102" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/FiazzMath.webp" alt="Fiaz Ur Rehman" class="profile-image">
        <div class="profile-basic-info">
            <h1>Fiaz Ur Rehman</h1>
            <div class="pronouns">(he/him)</div>
            <div class="position">Coordinator Mathematics Department / Assistant Director AS&R</div>
            <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>fiaz@northern.edu.pk</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>fiazurrehman11@gmail.com</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>+92-3455913837</div>
                </div>
              
            </div>
            
            <div class="social-links">
                <a href="https://www.researchgate.net/deref/http%3A%2F%2Fdx.doi.org%2F10.1139%2Fcjp-2019-0476" class="social-icon" target="_blank"><i class="fab fa-researchgate"></i></a>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Physical & Biological Sciences</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer & Coordinator</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Student Advising:</div>
                    <div class="advising-schedule">
                        <div class="day-schedule">
                            <span>Monday - Friday</span>
                            <span>9:00 AM - 4:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Fluid Mechanics</span>
                    <span class="keyword">Numerical Analysis</span>
                    <span class="keyword">Artificial Intelligence</span>
                    <span class="keyword">Differential Equations</span>
                    <span class="keyword">Bio-fluid Dynamics</span>
                    <span class="keyword">Mathematical Modeling</span>
                    <span class="keyword">Algorithm Development</span>
                </div>
            </div>

            <div class="section">
                <h2>Teaching Experience</h2>
                <div class="experience-item">
                    <div class="exp-position">Lecturer & Coordinator</div>
                    <div class="exp-institution">Northern University, Nowshera</div>
                    <div class="exp-duration">2020 - Present (3.5+ years)</div>
                </div>
                <div class="experience-item">
                    <div class="exp-position">Lecturer & Course Coordinator</div>
                    <div class="exp-institution">EPICS, Institute of Management Sciences, Rawalpindi</div>
                    <div class="exp-duration">2013 - 2017 (4 years)</div>
                </div>
                <div class="experience-item">
                    <div class="exp-position">Lecturer</div>
                    <div class="exp-institution">Prince Salman Colleges of Professional Education</div>
                    <div class="exp-duration">2009 - 2010 (1 year)</div>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>He is a Lecturer and Coordinator of the Mathematics Department at Northern University, Nowshera. With over 8.5 years of teaching experience across multiple institutions, he has developed strong expertise in mathematics education and departmental coordination.</p>
                
                <p>He holds an M.Phil in Applied Mathematics from Northern University and has demonstrated a strong commitment to both teaching and research. His professional journey includes significant roles at EPICS Institute of Management Sciences and Prince Salman Colleges, where he served as both lecturer and course coordinator.</p>
                
                <p>As Coordinator of the Mathematics Department at Northern University, Fiaz Ur Rehman plays a crucial role in departmental administration, curriculum development, and student guidance, contributing to the academic excellence of the institution.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <table>
                    <tr>
                        <th>Designation</th>
                        <th>Institution</th>
                        <th>Duration</th>
                    </tr>
                    <tr>
                        <td>Lecturer & Coordinator</td>
                        <td>Northern University, Nowshera</td>
                        <td>2020 - Present</td>
                    </tr>
                    <tr>
                        <td>Lecturer & Course Coordinator</td>
                        <td>EPICS, Institute of Management Sciences, Rawalpindi</td>
                        <td>2013 - 2017</td>
                    </tr>
                    <tr>
                        <td>Lecturer</td>
                        <td>Prince Salman Colleges of Professional Education</td>
                        <td>2009 - 2010</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>M.Phil</td>
                        <td>Applied Mathematics</td>
                        <td>Northern University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>M.Sc</td>
                        <td>Mathematics</td>
                        <td>International Islamic University, Islamabad</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>B.Sc</td>
                        <td>Double Mathematics & Physics</td>
                        <td>Asghar Mall Degree College, Rawalpindi</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Research & Publications</h2>
                
                <div class="publication-item">
                    <h3>Journal Publication</h3>
                    <p><strong>Khurram Javid</strong>, Zeeshan Asghar, <strong>Fiaz Ur Rehman</strong>, "Biomechanics of electro-kinetically modulated peristaltic motion of bio-fluid through a divergent complex wavy channel"</p>
                    <p><em>Canadian Journal of Physics</em> (2020) | DOI: <a href="https://doi.org/10.1139/cjp-2019-0476" target="_blank">10.1139/cjp-2019-0476</a> | Impact Factor: 1.032</p>
                </div>
                
                <h3>Research Interests</h3>
                <p>My primary research interests lie in <strong>Fluid Mechanics</strong>, where I explore the dynamics and behavior of fluid flow in various contexts. In <strong>Numerical Analysis</strong>, I focus on developing and implementing algorithms for solving mathematical problems numerically, ensuring accuracy and efficiency.</p>
                
                <p>I am interested to work in <strong>Artificial Intelligence</strong> that involves applying mathematical principles to create and optimize intelligent systems. Additionally, I have a deep interest in <strong>Differential Equations</strong>, both ordinary and partial, and their applications in modeling real-world phenomena.</p>
            </div>
            
            <div class="section">
                <h2>Professional Experience Summary</h2>
                <div class="experience-summary">
                    <div class="exp-summary-item">
                        <span class="exp-label">Total Teaching Experience:</span>
                        <span class="exp-value">8.5+ Years</span>
                    </div>
                    <div class="exp-summary-item">
                        <span class="exp-label">Northern University:</span>
                        <span class="exp-value">3.5 Years (2020-Present)</span>
                    </div>
                    <div class="exp-summary-item">
                        <span class="exp-label">EPICS Institute:</span>
                        <span class="exp-value">4 Years (2013-2017)</span>
                    </div>
                    <div class="exp-summary-item">
                        <span class="exp-label">Prince Salman Colleges:</span>
                        <span class="exp-value">1 Year (2009-2010)</span>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2>Departmental Responsibilities</h2>
                <ul>
                    <li>Coordinating mathematics department activities and curriculum</li>
                    <li>Course planning and scheduling</li>
                    <li>Student guidance and academic counseling</li>
                    <li>Departmental administration and management</li>
                    <li>Collaborating with faculty on academic initiatives</li>
                </ul>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2024 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>
     <div id="div103" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/sirsanaullah.webp" alt="Sana Ullah Yousufzai" class="profile-image">
        <div class="profile-basic-info">
            <h1>Sana Ullah Yousufzai</h1>
            <div class="position">HoD Nursing / Assistant Professor</div>
            <p>Department of Nursing, Faculty of Biological Sciences</p> <!-- Corrected Department and Faculty -->
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <!-- Placeholder email, update with actual address -->
                    <div>sana.yousufzai@university.edu.pk</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <!-- Placeholder phone, update with actual number -->
                    <div>0334-XXXXXXX</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>Department of Nursing, Health Sciences Block</div> <!-- Corrected Location -->
                </div>
            </div>
            
            <div class="social-links">
                <!-- Update links with actual profiles if available -->
                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-researchgate"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-google-scholar"></i></a>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Nursing</div> <!-- Corrected -->
                </div>
                
                <div class="info-item">
                    <div class="info-label">Faculty:</div>
                    <div class="info-content">Faculty of Biological Sciences</div> <!-- Corrected -->
                </div>
                
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor & HoD</div> <!-- Corrected -->
                </div>
                
                <div class="info-item">
                    <div class="info-label">Office Location:</div>
                    <div class="info-content">Health Sciences Block, Department of Nursing</div> <!-- Corrected -->
                </div>
                
                <div class="info-item">
                    <div class="info-label">Student Advising:</div>
                    <div class="advising-schedule">
                        <div class="day-schedule">
                            <span>Monday - Friday</span>
                            <span>9:00 AM - 4:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <!-- Placeholder keywords for Nursing; update with actual research interests -->
                    <span class="keyword">Patient Safety</span>
                    <span class="keyword">Nursing Education</span>
                    <span class="keyword">Clinical Practice</span>
                    <span class="keyword">Public Health</span>
                    <span class="keyword">Healthcare Quality</span>
                    <span class="keyword">Mental Health Nursing</span>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <!-- Placeholder biography; replace with actual information -->
                <p>He is the Head of the Department of Nursing and an Assistant Professor. He is an experienced academic and clinician dedicated to advancing nursing education and practice. With a background in both clinical nursing and academic leadership, he focuses on improving patient care standards and mentoring the next generation of nurses.</p>
                <p>He is currently pursuing his PhD and holds an MS in Nursing. His professional interests include curriculum development, clinical skill enhancement, and research that bridges the gap between academic theory and practical healthcare delivery.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <table>
                    <tr>
                        <th>Designation</th>
                        <th>Institution</th>
                        <th>Duration</th>
                    </tr>
                    <!-- Placeholder appointments; replace with actual history -->
                    <tr>
                        <td>HoD Nursing / Assistant Professor</td>
                        <td>Northern University</td>
                        <td>YYYY - Present</td>
                    </tr>
                    <tr>
                        <td>Senior Lecturer</td>
                        <td>Institute of Nursing Sciences, Khyber Medical University</td>
                        <td>YYYY - YYYY</td>
                    </tr>
                    <tr>
                        <td>Clinical Nurse</td>
                        <td>Major Public Hospital</td>
                        <td>YYYY - YYYY</td>
                    </tr>
                </table>
            </div>
            
            <div class="section">
                <h2>Teaching & Research</h2>
                
                <h3>Teaching Interests</h3>
                <!-- Placeholder teaching interests -->
                <p>Medical-Surgical Nursing, Nursing Leadership & Management, Clinical Education, Research Methodology in Nursing.</p>
                
                <h3>Research Interests</h3>
                <!-- Placeholder research interests -->
                <p>Nursing Pedagogy, Patient Safety and Outcomes, Healthcare Accessibility, Mental Health Interventions, Chronic Disease Management.</p>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <table>
                    <tr>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Institution</th>
                        <th>Year</th>
                    </tr>
                    <tr>
                        <td>PhD (In Progress)</td>
                        <td>Nursing Sciences</td>
                        <td>Northern University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>MS Nursing</td>
                        <td>Nursing</td>
                        <td>Institute of Nursing Sciences, Khyber Medical University</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>BS Nursing</td>
                        <td>Nursing</td>
                        <td>Institute of Nursing Sciences, Khyber Medical University</td>
                        <td>-</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University - Department of Nursing | All Rights Reserved</p> <!-- Corrected Department in footer -->
    </footer>
</div>
      <div id="div104" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.jpeg" alt="Abdul Hameed" class="profile-image">
        <div class="profile-basic-info">
            <h1>Abdul Hameed</h1>
            <div class="position">Lecturer</div>
            <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>Email not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>Phone not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>Department of Mathematics</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Information not available</span>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>Biography information not available.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <p>Appointment information not available.</p>
            </div>
            
            <div class="section">
                <h2>Teaching & Research</h2>
                <p>Teaching and research information not available.</p>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <p>Education information not available.</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>
    <div id="div106" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.jpeg" alt="Bilal Rashid" class="profile-image">
        <div class="profile-basic-info">
            <h1>Bilal Rashid</h1>
            <div class="position">Lecturer</div>
            <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>Email not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>Phone not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>Department of Mathematics</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Lecturer</div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Information not available</span>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>Biography information not available.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <p>Appointment information not available.</p>
            </div>
            
            <div class="section">
                <h2>Teaching & Research</h2>
                <p>Teaching and research information not available.</p>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <p>Education information not available.</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>
 <div id="div107" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.jpeg" alt="Atiq Ahmed" class="profile-image">
        <div class="profile-basic-info">
            <h1> Saif Ullah</h1>
            <div class="position">Junior Lecturer</div>
            <p>Department of Mathematics, Faculty of Physical & Biological Sciences</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>Email not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>Phone not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>Department of Mathematics</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Junior Lecturer</div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Information not available</span>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>Biography information not available.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <p>Appointment information not available.</p>
            </div>
            
            <div class="section">
                <h2>Teaching & Research</h2>
                <p>Teaching and research information not available.</p>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <p>Education information not available.</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>
      <div id="div108" class="content-div">
  <div class="profile-header">
    <img src="assets/img/faculty/Tahir Ali Shah.webp" alt="Dr. Syed Tahir Ali Shah" class="profile-image">
    <div class="profile-basic-info">
      <h1>Dr. Syed Tahir Ali Shah</h1>
      <div class="position">HoD Urdu / Asssociate Professor</div>
    </div>
  </div>

  <div class="main-content">
    <div class="sidebar">
      <div class="section">
        <h2>Quick Info</h2>

        <div class="info-item">
          <div class="info-label">Position:</div>
          <div class="info-content">HoD Urdu / Asssociate Professo</div>
        </div>

        <div class="info-item">
          <div class="info-label">Office Location:</div>
          <div class="info-content">Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan</div>
        </div>

     

        <div class="info-item">
          <div class="info-label">Availability:</div>
          <div class="info-content">Monday – Friday, 9:00 AM – 4:00 PM</div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="section">
        <h2>Education</h2>
        <table>
          <tr>
            <th>Degree</th>
            <th>Field</th>
            <th>Institution</th>
          </tr>
          <tr>
            <td>Ph.D.</td>
            <td>Urdu</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>M.Phil.</td>
            <td>Urdu</td>
            <td>Northern University</td>
          </tr>
          <tr>
            <td>MA</td>
            <td>Urdu</td>
            <td>University of Peshawar</td>
          </tr>
          <tr>
            <td>BA</td>
            <td>Urdu</td>
            <td>University of Peshawar</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
    <div id="div109" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/DrMunawar.webp" alt="Dr. Munawar Hussain" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Munawar Hussain</h1>
            <div class="position">Professor</div>
            <p>Department of Urdu</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>Email not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>Phone not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>Department of Urdu</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Urdu</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Professor</div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Information not available</span>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>Biography information not available.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <p>Appointment information not available.</p>
            </div>
            
            <div class="section">
                <h2>Teaching & Research</h2>
                <p>Teaching and research information not available.</p>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <p>PhD Urdu, Jamshoro University Sindh<br>
                   MA Urdu, Punjab University<br>
                   BA Urdu, Punjab University</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>
<div id="div110" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dr. Nazar M Abid.webp" alt="Dr. Nazar Abid" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Nazar Abid</h1>
            <div class="position">Assistant Professor</div>
            <p>Department of Urdu</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>Email not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>Phone not available</div>
                </div>
                <div class="contact-item">
                    <!-- <i class="fas fa-map-marker-alt"></i> -->
                    <!-- <div>Department of Urdu</div> -->
                </div>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Information not available</span>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>Biography information not available.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <p>Appointment information not available.</p>
            </div>
            
            <div class="section">
                <h2>Teaching & Research</h2>
                <p>Teaching and research information not available.</p>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <p>Education information not available.</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>
<div id="div111" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/dummy.webp" alt="Dr. Nazar Abid" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Muhammad Ismail</h1>
            <div class="position">Assistant Professor</div>
            <p>Department of Urdu</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>Email not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>Phone not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <!-- <div>Department of Urdu</div> -->
                </div>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Mathematics</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Assistant Professor</div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Information not available</span>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>Biography information not available.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <p>Appointment information not available.</p>
            </div>
            
            <div class="section">
                <h2>Teaching & Research</h2>
                <p>Teaching and research information not available.</p>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <p>Education information not available.</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University - Department of Mathematics | All Rights Reserved</p>
    </footer>
</div>
<div id="div112" class="content-div">
    <div class="profile-header">
        <img src="assets/img/faculty/Dr Subhan Urdu.webp" alt="Dr. Subhanullah" class="profile-image">
        <div class="profile-basic-info">
            <h1>Dr. Subhanullah</h1>
            <div class="position">Adjunct Faculty</div>
            <p>Department of Urdu</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>Email not available</div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>Phone not available</div>
                </div>
               
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2>Quick Info</h2>
                <div class="info-item">
                    <div class="info-label">Department:</div>
                    <div class="info-content">Department of Urdu</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Position:</div>
                    <div class="info-content">Adjunct Faculty</div>
                </div>
            </div>
            
            <div class="section">
                <h2>Research Keywords</h2>
                <div class="keywords">
                    <span class="keyword">Information not available</span>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>Biography</h2>
                <p>Biography information not available.</p>
            </div>
            
            <div class="section">
                <h2>Academic Appointments</h2>
                <p>Appointment information not available.</p>
            </div>
            
            <div class="section">
                <h2>Teaching & Research</h2>
                <p>Teaching and research information not available.</p>
            </div>
            
            <div class="section">
                <h2>Education</h2>
                <p>PhD Urdu, University of Peshawar<br>
                   MPhil Urdu, Islamia College University<br>
                   MA Urdu, University of Peshawar<br>
                   BA Urdu, University of Peshawar</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2023 Northern University - Department of Urdu | All Rights Reserved</p>
    </footer>
</div>
</body>
</html>
<script>
// Get clicked ID from PHP
let clickedId = "<?php echo $clickedId; ?>";

// Show only that div
if(clickedId){
  document.querySelectorAll(".content-div").forEach(div => {
    if(div.id === clickedId){
      div.style.display = "block";
    } else {
      div.style.display = "none";
    }
  });
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Apply #3e4095 color to all titles and designations
    const elementsToColor = [
        'h1', 'h2', '.position', '.info-label', 'th'
    ];
    
    elementsToColor.forEach(selector => {
        const elements = document.querySelectorAll(selector);
        elements.forEach(element => {
            element.style.color = '#3e4095';
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Apply color to h1 and position
    const h1Elements = document.querySelectorAll('h1');
    const positionElements = document.querySelectorAll('.position');
    
    h1Elements.forEach(element => {
        element.style.color = '#3e4095';
    });
    
    positionElements.forEach(element => {
        element.style.color = '#3e4095';
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove all phone numbers
    const phoneItems = document.querySelectorAll('.contact-item');
    phoneItems.forEach(item => {
        if (item.textContent.includes('+92') || item.querySelector('.fa-phone')) {
            item.remove();
        }
    });
    
    // Remove personal emails (keep only @northern.edu.pk emails)
    const emailItems = document.querySelectorAll('.contact-item');
    emailItems.forEach(item => {
        if (item.querySelector('.fa-envelope')) {
            const emailDiv = item.querySelector('div');
            if (emailDiv && !emailDiv.textContent.includes('@northern.edu.pk')) {
                item.remove();
            }
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Find all contact items
    const contactItems = document.querySelectorAll('.contact-item');
    
    contactItems.forEach(item => {
        const icon = item.querySelector('i');
        const textDiv = item.querySelector('div');
        
        if (!textDiv) return;
        
        // Remove phone numbers
        if (icon && icon.classList.contains('fa-phone')) {
            item.remove();
        }
        
        // Remove personal emails
        if (icon && icon.classList.contains('fa-envelope')) {
            if (!textDiv.textContent.includes('@northern.edu.pk')) {
                item.remove();
            }
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove all phone numbers only
    const elements = document.querySelectorAll('*');
    elements.forEach(element => {
        if (element.children.length === 0) {
            element.textContent = element.textContent
                .replace(/\+\d{2,}\s?\d{5,}\s?\d{5,}/g, '')
                .replace(/\d{3}[-\.\s]??\d{3}[-\.\s]??\d{4}/g, '');
        }
    });
    
    // Remove elements containing phone numbers
    document.querySelectorAll('.contact-item, .info-item').forEach(item => {
        if (item.textContent.match(/\+\d{2,}/) || item.textContent.match(/\d{10,}/)) {
            item.remove();
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Make all emails clickable
    const emailElements = document.querySelectorAll('*');
    emailElements.forEach(element => {
        if (element.children.length === 0) {
            const text = element.textContent;
            const emailRegex = /([a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z0-9._-]+)/gi;
            element.innerHTML = text.replace(emailRegex, '<a href="mailto:$1" style="color: #3e4095;">$1</a>');
        }
    });

    // Make all website links clickable
    const linkElements = document.querySelectorAll('*');
    linkElements.forEach(element => {
        if (element.children.length === 0) {
            const text = element.textContent;
            const urlRegex = /(https?:\/\/[^\s]+)/gi;
            element.innerHTML = text.replace(urlRegex, '<a href="$1" target="_blank" style="color: #3e4095;">$1</a>');
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Apply #3e4095 color to all titles, designations, and links
    const elementsToColor = [
        'h1', 'h2', '.position', '.info-label', 'th',
        'a', '.social-links a', '.contact-item a'
    ];
    
    elementsToColor.forEach(selector => {
        const elements = document.querySelectorAll(selector);
        elements.forEach(element => {
            element.style.color = '#3e4095';
        });
    });

    // Make all links underlined and same color
    const allLinks = document.querySelectorAll('a');
    allLinks.forEach(link => {
        link.style.color = '#3e4095';
        link.style.textDecoration = 'underline';
    });

    // Make all emails clickable and styled
    const emailElements = document.querySelectorAll('*');
    emailElements.forEach(element => {
        if (element.children.length === 0) {
            const text = element.textContent;
            const emailRegex = /([a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z0-9._-]+)/gi;
            element.innerHTML = text.replace(emailRegex, '<a href="mailto:$1" style="color: #3e4095; text-decoration: underline;">$1</a>');
        }
    });

    // Make all website links clickable and styled
    const linkElements = document.querySelectorAll('*');
    linkElements.forEach(element => {
        if (element.children.length === 0) {
            const text = element.textContent;
            const urlRegex = /(https?:\/\/[^\s]+)/gi;
            element.innerHTML = text.replace(urlRegex, '<a href="$1" target="_blank" style="color: #3e4095; text-decoration: underline;">$1</a>');
        }
    });

    // Remove phone numbers
    const contactItems = document.querySelectorAll('.contact-item');
    contactItems.forEach(item => {
        const icon = item.querySelector('i');
        const textDiv = item.querySelector('div');
        
        if (!textDiv) return;
        
        // Remove phone numbers
        if (icon && icon.classList.contains('fa-phone')) {
            item.remove();
        }
        
        // Remove personal emails
        if (icon && icon.classList.contains('fa-envelope')) {
            if (!textDiv.textContent.includes('@northern.edu.pk')) {
                item.remove();
            }
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Apply #3e4095 color to all titles, designations, and underlined text
    const elementsToColor = [
        'h1', 'h2', '.position', '.info-label', 'th',
        'a', '.social-links a', '.contact-item a',
        '.day-schedule span', '.keyword', '.language-name',
        '.exp-position', '.exp-institution', '.exp-label',
        '.exp-value', '.skill', '.language-proficiency'
    ];
    
    elementsToColor.forEach(selector => {
        const elements = document.querySelectorAll(selector);
        elements.forEach(element => {
            element.style.color = '#3e4095';
        });
    });

    // Make all links underlined and same color
    const allLinks = document.querySelectorAll('a');
    allLinks.forEach(link => {
        link.style.color = '#3e4095';
        link.style.textDecoration = 'underline';
    });

    // Style all schedule items and keywords
    const scheduleItems = document.querySelectorAll('.day-schedule span');
    scheduleItems.forEach(item => {
        item.style.color = '#3e4095';
    });

    const keywords = document.querySelectorAll('.keyword');
    keywords.forEach(keyword => {
        keyword.style.color = '#3e4095';
        keyword.style.border = '1px solid #3e4095';
    });

    // Style language items
    const languageNames = document.querySelectorAll('.language-name');
    languageNames.forEach(item => {
        item.style.color = '#3e4095';
    });

    const languageProficiency = document.querySelectorAll('.language-proficiency');
    languageProficiency.forEach(item => {
        item.style.color = '#3e4095';
    });

    // Style experience items
    const expPositions = document.querySelectorAll('.exp-position');
    expPositions.forEach(item => {
        item.style.color = '#3e4095';
    });

    const expInstitutions = document.querySelectorAll('.exp-institution');
    expInstitutions.forEach(item => {
        item.style.color = '#3e4095';
    });

    // Style skills
    const skills = document.querySelectorAll('.skill');
    skills.forEach(skill => {
        skill.style.color = '#3e4095';
        skill.style.border = '1px solid #3e4095';
    });

    // Make all emails clickable and styled
    const emailElements = document.querySelectorAll('*');
    emailElements.forEach(element => {
        if (element.children.length === 0) {
            const text = element.textContent;
            const emailRegex = /([a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z0-9._-]+)/gi;
            element.innerHTML = text.replace(emailRegex, '<a href="mailto:$1" style="color: #3e4095; text-decoration: underline;">$1</a>');
        }
    });

    // Make all website links clickable and styled
    const linkElements = document.querySelectorAll('*');
    linkElements.forEach(element => {
        if (element.children.length === 0) {
            const text = element.textContent;
            const urlRegex = /(https?:\/\/[^\s]+)/gi;
            element.innerHTML = text.replace(urlRegex, '<a href="$1" target="_blank" style="color: #3e4095; text-decoration: underline;">$1</a>');
        }
    });

    // Remove phone numbers
    const contactItems = document.querySelectorAll('.contact-item');
    contactItems.forEach(item => {
        const icon = item.querySelector('i');
        const textDiv = item.querySelector('div');
        
        if (!textDiv) return;
        
        // Remove phone numbers
        if (icon && icon.classList.contains('fa-phone')) {
            item.remove();
        }
        
        // Remove personal emails
        if (icon && icon.classList.contains('fa-envelope')) {
            if (!textDiv.textContent.includes('@northern.edu.pk')) {
                item.remove();
            }
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add CSS to fix link underline color
    const style = document.createElement('style');
    style.textContent = `
        a {
            text-decoration-color: #3e4095 !important;
        }
        .social-links a {
            text-decoration: none !important;
        }
        .contact-item a {
            text-decoration-color: #3e4095 !important;
        }
        a[style*="text-decoration: underline"] {
            text-decoration-color: #3e4095 !important;
        }
    `;
    document.head.appendChild(style);

    // Rest of your existing code...
    const elementsToColor = [
        'h1', 'h2', '.position', '.info-label', 'th',
        'a', '.social-links a', '.contact-item a',
        '.day-schedule span', '.keyword', '.language-name',
        '.exp-position', '.exp-institution', '.exp-label',
        '.exp-value', '.skill', '.language-proficiency'
    ];
    
    elementsToColor.forEach(selector => {
        const elements = document.querySelectorAll(selector);
        elements.forEach(element => {
            element.style.color = '#3e4095';
        });
    });

    // Make all links underlined and same color
    const allLinks = document.querySelectorAll('a');
    allLinks.forEach(link => {
        link.style.color = '#3e4095';
        link.style.textDecoration = 'underline';
        link.style.textDecorationColor = '#3e4095'; // Add this line
    });

    // Continue with the rest of your existing code...
});
</script>




</body>
</html>
