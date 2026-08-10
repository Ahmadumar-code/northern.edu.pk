from pathlib import Path
path = Path('QEC.php')
text = path.read_text('utf-8')
start_token = '<div id="qec-capacity-content" class="container-fluid hidden" style="margin-bottom:200px">'
end_token = '    <style>'
start = text.find(start_token)
end = text.find(end_token, start)
if start == -1 or end == -1:
    raise SystemExit('Could not find qec capacity content boundaries')
new_content = '''<div id="qec-capacity-content" class="container-fluid hidden" style="margin-bottom:200px">
        <div id="qec-capacity" class="content col-lg-11">
          <div class="row">
            <div class="col-sm-12" style="text-align: left;">
              <h2 class="blue main-head">
                QEC Capacity Building
              </h2><br>
              <p class="desc">
                The Quality Enhancement Cell (QEC) at Northern University Nowshera strengthens institutional capacity through training, mentorship, and workshops. Please choose a tab below to view PSG Capacity Training or other capacity-building activities.
              </p>
              <div class="row mb-4">
                <div class="col-md-6 mb-3">
                  <img src="assets1/images/QEC2.webp" alt="QEC Capacity Building" class="img-fluid rounded">
                </div>
                <div class="col-md-6 mb-3">
                  <img src="assets1/images/QEC 12.webp" alt="QEC Capacity Building" class="img-fluid rounded">
                </div>
              </div>

              <div class="container-fluid mt-5 course-container">
                <div class="nav-wrapper">
                  <ul class="nav nav-tabs nav-section" role="tablist" style="list-style: none; padding: 0; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                    <li class="nav-item" role="presentation" style="flex: 1; text-align: center;">
                      <a href="#" class="nav-link" id="bscs-tab" data-program="NAHE-HEC-NUMP" style="font-weight: 500; text-decoration: none; padding: 12px 16px; display: block; border: 1px solid #3e4095; border-radius: 8px;">NAHE-HEC-NUMP</a>
                    </li>
                    <li class="nav-item" role="presentation" style="flex: 1; text-align: center;">
                      <a href="#" class="nav-link" id="software-engineering-tab" data-program="PSG-Capacity" style="font-weight: 500; text-decoration: none; padding: 12px 16px; display: block; border: 1px solid #3e4095; border-radius: 8px;">PSG Capacity Training</a>
                    </li>
                  </ul>
                </div>
              </div>

              <div id="capacity-tab-placeholder" class="mb-5" style="background: #eef7ff; border: 1px solid #c7dbff; color: #1a3b72; padding: 18px; border-radius: 10px;">
                Select a tab to view QEC Capacity Building details.
              </div>

              <div id="psg-content" class="capacity-tab-content">
                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <div class="session-details">
                      <p><strong>📅 Date: </strong> April 16, 2026 </p>
                      <p><strong>⏰ Time:</strong> 02:00 PM – 03:30 PM </p>
                      <p><strong>📍 Venue:</strong> Conference Room</p>
                      <p><strong>🏫 Mode:</strong> On-Campus</p>
                    </div>
                  </div>
                  <p><strong>Speaker:</strong> Prof. Dr. Anis Ahmad (SI)</p>
                  <div class="session-description">
                    <p class="desc">
                      Prof. Dr. Anis Ahmad (SI) is a social scientist and Meritorious Professor of Comparative Ethics & Religions. He is founding Vice Chancellor of Riphah International University, Islamabad, Pakistan and has held academic roles in Malaysia, Pakistan, and the United States.
                    </p>
                    <p class="desc">
                      He carries teaching experience in universities in the United States, China, Malaysia and Pakistan, and staff colleges across Pakistan.
                    </p>
                    <p class="desc">
                      Dr. Anis has published more than 100 research papers and contributed to major international encyclopedias and journals.
                    </p>
                  </div>
                </div>

                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <div class="session-details">
                      <p><strong>📅 Date:</strong> April 16, 2026 (Thursday)</p>
                      <p><strong>⏰ Time:</strong> 02:00 PM</p>
                      <p><strong>📍 Venue:</strong> Conference Room</p>
                    </div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      Under the Mentoring Program for Universities (MPU), an online orientation session will guide the effective implementation of the program.
                    </p>
                  </div>
                </div>

                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <h3 class="blue">🎓 PREE Training Session (On-Campus) 🎓</h3>
                    <div class="session-details">
                      <p><strong>📅 Date:</strong> Friday, 26 December</p>
                      <p><strong>⏰ Time:</strong> 11:00 a.m.</p>
                      <p><strong>📍 Venue:</strong> Board Room, Northern University Nowshera</p>
                      <p><strong>🏫 Mode:</strong> On-Campus</p>
                      <p><strong>👨‍🏫 Trainer:</strong> Dr. Mubashir Ahmad</p>
                    </div>
                  </div>
                  <div class="hec-image-container">
                    <img src="assets1/images/free.webp" alt="PREE Training Session (On-Campus)" class="session-image">
                    <div class="image-caption">
                      Northern University Nowshera's PREE Training Session (On-Campus)
                    </div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      The Quality Enhancement Cell (QEC), Northern University Nowshera, is organizing a PREE Training Session for Program Team (PT) Members to strengthen understanding and effective implementation of PREE processes.
                    </p>
                    <h4 class="section-subtitle">📘 Why Attend?</h4>
                    <ul class="engagement-list">
                      <li>Clear understanding of PREE framework</li>
                      <li>Guidance on EOIs & evidence mapping</li>
                      <li>Improved accreditation readiness</li>
                    </ul>
                    <div class="notice-box">
                      <p><strong>🔔 Important Notice:</strong> Attendance is mandatory for all PT Members.</p>
                    </div>
                    <div class="organizer-info">
                      <p><strong>📩 Organized by:</strong> Quality Enhancement Cell (QEC)</p>
                      <p><strong>🏛 Institution:</strong> Northern University Nowshera</p>
                    </div>
                  </div>
                </div>
              </div>

              <div id="nahe-content" class="capacity-tab-content">
                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <h3 class="blue">Participation in HEC Deliberative Session on Higher Education Statistics (HES)</h3>
                    <div class="session-details">
                      <p><strong>📅 Date:</strong> 18 November 2025</p>
                      <p><strong>📍 Location:</strong> HEC Regional Center, Hayatabad Peshawar</p>
                    </div>
                  </div>
                  <div class="hec-image-container">
                    <img src="assets1/images/qec123.webp" alt="HEC Deliberative Session on Higher Education Statistics" class="session-image">
                    <div class="image-caption">
                      Northern University Nowshera's participation in HEC Deliberative Session
                    </div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      I am pleased to share that Northern University Nowshera has been officially included among the Higher Education Institutions invited to the Deliberative Session on Higher Education Statistics (FY 2023–24 & 2024–25) organized by the Higher Education Commission (HEC).
                    </p>
                    <p class="desc">
                      This session brought together nominated focal persons from universities across Khyber Pakhtunkhwa to discuss, review, and strengthen data management and reporting mechanisms for HES.
                    </p>
                    <p class="desc">
                      Our participation reflects our commitment to quality assurance, institutional transparency, and continuous improvement in higher education.
                    </p>
                    <p class="desc">
                      Looking forward to a productive session and meaningful outcomes for strengthening the quality framework. 🌟📊🎓
                    </p>
                  </div>
                  <div class="signature">
                    <p><strong>Dr. Mubashir Ahmad</strong><br>
                      Director QEC<br>
                      Northern University Nowshera</p>
                  </div>
                </div>
                <div class="capacity-building-item">
                  <div class="capacity-header">
                    <h3 class="blue">Northern University Nowshera Participates in WRAP Consortium Meeting on Climate-Resilient Water Governance</h3>
                    <div class="session-details">
                      <p><strong>📅 Date:</strong> 25 November 2025</p>
                      <p><strong>📍 Venue:</strong> Video Conference Room, Old Academic Block, UET Mardan</p>
                      <p><strong>🏢 Organized by:</strong> International Water Management Institute (IWMI) in collaboration with UK International Development</p>
                    </div>
                  </div>
                  <div class="wrap-image-container">
                    <img src="assets1/images/qec12.webp" alt="Northern University Nowshera participation in WRAP Consortium Meeting on Climate-Resilient Water Governance" class="wrap-meeting-image">
                    <div class="image-caption">
                      Northern University Nowshera's participation in the WRAP Consortium Meeting focusing on climate-resilient water governance solutions
                    </div>
                  </div>
                  <div class="meeting-overview">
                    <h4 class="section-subtitle">Meeting Overview</h4>
                    <p class="desc">
                      The meeting brought together academic leaders, researchers, and policy experts to discuss progress under the WRAP Programme and explore future pathways for enhanced water governance, climate resilience, and research collaboration across Pakistan.
                    </p>
                    <p class="desc"><strong>Participants engaged in:</strong></p>
                    <ul class="engagement-list">
                      <li>Presentations on ongoing institutional research initiatives</li>
                      <li>Discussions on water, environment, and food security challenges</li>
                      <li>Exploration of collaborative research synergies among universities</li>
                      <li>A guided visit to UET Mardan's research facilities</li>
                    </ul>
                  </div>
                  <div class="university-representation">
                    <h4 class="section-subtitle">Representation from Northern University Nowshera</h4>
                    <p class="desc">
                      <strong>Dr. Mubashir Ahmad</strong> represented the University and highlighted its commitment to:
                    </p>
                    <ul class="commitment-list">
                      <li>Advancing research on water governance and sustainable development</li>
                      <li>Strengthening academic and technical collaboration with national and international partners</li>
                      <li>Contributing to evidence-based policy development for climate resilience</li>
                    </ul>
                  </div>
                  <div class="acknowledgment">
                    <h4 class="section-subtitle">Acknowledgment</h4>
                    <p class="desc">
                      Northern University Nowshera extends sincere appreciation to IWMI, UK International Development, and UET Mardan for inviting the University to this important forum and for fostering a collaborative environment that supports impactful research and innovation.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>''' 
text = text[:start] + new_content + text[end:]
path.write_text(text,'utf-8')
print('rewrote')
