<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>AI ML Pioneer Summit 2024 - Student Research Conference | PCCOE</title>
      <meta name="description" content="Join AIML Pioneer Summit 2024 at PCCOE. Showcase innovative AI & ML research across sustainable development, healthcare & finance. Register for this student conference!">
      <meta name="keywords" content="AI ML Pioneer Summit, student research conference, machine learning applications, sustainable AI development, domain-specific AI, PCCOE CSE AIML, student research opportunities">
      <link rel="stylesheet" href="../assets/css/ai-ml-pioneer-summit.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   </head>
   <body>
      <div class="main">
         <!--nav class="navbar">
            <div class="icon">
               <h2 class="logo">
                  <img src="../assets/images/ai-ml-pioneer-summit/ai-ml-pioneer-summit-2024-logo.webp" alt="Logo" class="logo-image" style="height: 40px; margin-right: 8px;">AI ML Pioneer Summit
               </h2>
            </div>
            <div class="menu">
               <ul>
                  <li><a href="#home">Home</a></li>
                  <li><a href="#about">About</a></li>
                  <li><a href="#gallery">Gallery</a></li>
                  <li><a href="#domains">Domains</a></li>
                  <li><a href="#guidelines">Guidelines</a></li>
                  <li><a href="#winners">Winners</a></li>
                  <li><a href="#event-contact-details">Contact</a></li>
               </ul>
            </div>
            <div class="hamburger" onclick="toggleMenu()">
               <span></span>
               <span></span>
               <span></span>
            </div->
         </nav-->
		 <nav>
			<center><h2 class="logo"><img src="../assets/images/ai-ml-pioneer-summit/ai-ml-pioneer-summit-2024-logo.webp" alt="Logo" class="logo-image" style="height: 40px; margin-right: 8px; margin-bottom: -10px;">AI ML Pioneer Summit</center></h2>
		 </nav>
         <div class="main-text" id="home">
            <div class="main-text-div">
               <h1>AI ML Pioneers Summit <br>for SY Students CSE (AIML) 2024</h1>
               <p class="sub-text">
                  Share your ideas, review articles, and discuss future research directions <br>in Artificial Intelligence & Machine Learning.
               </p>
            </div>
         </div>
      </div>
	  
	  <div class="content">
		<div class="guidelines" id="about">
			<h2><i class="fas fa-list-alt"></i> About Event</h2>
			    <p class="sub-text">The third-year students of the Department of Computer Science and Engineering (AI & ML) organized the Baby Conference: “AIML Pioneer Summit 2024”, a dynamic platform dedicated to showcasing the innovative research endeavors of second-year students. The conference focused on three major tracks:</p>
				
				<ul>
					<li><i class='fas fa-angle-double-right'></i> Advanced Machine Learning Techniques and Applications</li>
					<li><i class='fas fa-angle-double-right'></i> AI-Driven Solutions for Sustainable Development</li>
					<li><i class='fas fa-angle-double-right'></i> Domain-Specific AI.</li>
				</ul>
				
				<p class="sub-text">The event commenced with a welcome speech by Aayush Bodkhe, the General Chair of the conference, who set an enthusiastic tone for the day, highlighting the importance of academic research and collaboration in AI and ML.</p>

				<p class="sub-text">Mr. Jayesh Dave, Head of Business Development at Cnergee Technologies Pvt. Ltd., delivered the plenary speech. His insights into the current applications of AI and ML, alongside future opportunities in the industry, provided a motivational start for all participants.</p>

				<p class="sub-text">The Head of the CSE (AI & ML) department offered encouraging words, commending the second-year students for their commitment to research and innovation in AI and ML.</p>
		</div>
	  </div>
	 
	  <div class="content">
		<div class="guidelines" id="gallery">
			<h2><i class="fas fa-list-alt"></i> Gallery</h2>
			
			<div id="slider">  
				<div class="slides">  
					<center><img src="../assets/images/ai-ml-pioneer-summit/ai-ml-pioneer-summit-2024-gallery-01.webp" width="60%"/></center>
				</div>
				  
				<div class="slides">  
					<center><img src="../assets/images/ai-ml-pioneer-summit/ai-ml-pioneer-summit-2024-gallery-02.webp" width="60%"/></center>
				</div>
				  
				<div class="slides">  
					<center><img src="../assets/images/ai-ml-pioneer-summit/ai-ml-pioneer-summit-2024-gallery-03.webp" width="60%"/></center>
				</div> 
				  
				<div class="slides">  
					<center><img src="../assets/images/ai-ml-pioneer-summit/ai-ml-pioneer-summit-2024-gallery-04.webp" width="60%"/></center>
				</div>  
				  
				<div id="dot"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="dot"></span></div>
				  
			</div>	
					    
		    <script>
				var index = 0;
				var slides = document.querySelectorAll(".slides");
				var dot = document.querySelectorAll(".dot");

				function changeSlide(){

				  if(index<0){
					index = slides.length-1;
				  }
				  
				  if(index>slides.length-1){
					index = 0;
				  }
				  
				  for(let i=0;i<slides.length;i++){
					slides[i].style.display = "none";
					dot[i].classList.remove("active");
				  }
				  
				  slides[index].style.display= "block";
				  dot[index].classList.add("active");
				  
				  index++;
				  
				  setTimeout(changeSlide,5000);
				  
				}

				changeSlide();
			</script> 
			   
		</div>
	  </div>
	  
      <div class="content">
         <!-- Guidelines Section -->
         <div class="guidelines" id="guidelines">
            <h2><i class="fas fa-list-alt"></i> Guidelines</h2>
            <ul>
               <li><i class="fas fa-users"></i> The group should not have more than 3 students.</li>
               <li><i class="fas fa-check-circle"></i> Choose any one track from the list given below.</li>
               <li><i class="fas fa-file-alt"></i> Research paper should not be longer than 6 pages (single-sided).</li>
               <li><i class="fas fa-file-signature"></i> Paper must have a proper format (Intro, Lit review, Methodology, etc.).</li>
               <li><i class="fas fa-ban"></i> Paper should be plagiarism free with proper citations.</li>
               <li><i class="fas fa-calendar-alt"></i> Submit papers by 04/10/2024.</li>
               <li><i class="fas fa-desktop"></i> Presentation should be no more than 8 slides.</li>
               <li><i class="fas fa-clock"></i> 10 min presentation, followed by 5 min Q&A.</li>
               <li><i class="fas fa-file-powerpoint"></i> Presentation should use the provided templates.</li>
            </ul>
         </div>
         <!-- Domains Section -->
         <div class="domains" id="domains">
            <h2><i class="fas fa-brain"></i> Domains</h2>
            <ul>
               <li><i class="fas fa-robot"></i> Advanced Machine Learning Techniques and Applications</li>
               <li><i class="fas fa-globe"></i> AI-Driven Solutions for Sustainable Development</li>
               <li><i class="fas fa-industry"></i> Domain-Specific AI: Healthcare, Finance, Agriculture, etc.</li>
            </ul>
         </div>
      </div>
	  
	  <div class="content">
		<div class="guidelines" id="winners">
			<h2><i class="fas fa-list-alt"></i> Winners</h2>
			
			<div class="event-info">
			
				<div class="event-date-time">
					<p class="sub-text"><b>ADS 25 (Winners)</b></p>

					<p class="sub-text"><i class='fas fa-caret-right'></i> 123B1C051: Piyush Daspute &nbsp; <i class='fas fa-caret-right'></i> 123B1C004: Om Deshmukh &nbsp; <i class='fas fa-caret-right'></i> 123B1C025: Om Pangaonkar</p>
					
					<img src="../assets/images/ai-ml-pioneer-summit/ai-ml-pioneer-summit-2024-ads-25-winners.webp" style="width: 350px; max-width: 100%; height: auto;">
				</div>
				
				<div class="event-date-time">
					<p class="sub-text"><b>MLT 20 (First Runner-Up)</b></p>

					<p class="sub-text"><i class='fas fa-caret-right'></i> 123B1C024: Ruturaj Pandharkar &nbsp; <i class='fas fa-caret-right'></i> 123B1C053: Trupti Sukale &nbsp; <i class='fas fa-caret-right'></i>	123B1C059: Abhishek Nikam</p>
					
					<img src="../assets/images/ai-ml-pioneer-summit/ai-ml-pioneer-summit-2024-mlt-20-first-runner-up.webp" style="width: 350px; max-width: 100%; height: auto;">
				</div>
				
				<div class="event-date-time">
					<p class="sub-text"><b>DS3 (Second Runner-Up)</b></p>
	 
					<p class="sub-text"><i class='fas fa-caret-right'></i> 123B1C031: Prasad Rajendra Pawar &nbsp; <i class='fas fa-caret-right'></i> 123B1C039: Om Rajesh Shrigiriwar &nbsp; <i class='fas fa-caret-right'></i> 123B1C048: Akhilesh Anand Mohorir </p>
					
					<img src="../assets/images/ai-ml-pioneer-summit/ai-ml-pioneer-summit-2024-ds3-second-runner-up.webp" style="width: 350px; max-width: 100%; height: auto;">
				</div>
			
			</div>			
			   
		</div>
	  </div>
	  
      <div class="event-contact-details" id="event-contact-details">
         <h2>Event & Contact Details</h2>
         <div class="event-info">
            <div class="event-date-time">
               <h3><i class="fas fa-calendar-alt"></i> Date & Time</h3>
               <div class="date-time-info">
                  <div class="date">
                     <i class="fas fa-calendar-day"></i>
                     <p>24 October 2024</p>
                  </div>
                  <div class="time">
                     <i class="fas fa-clock"></i>
                     <p>9:00 AM - 4:00 PM</p>
                  </div>
               </div>
            </div>
            <div class="contact-info">
               <h3><i class="fas fa-envelope"></i> Contact</h3>
               <p>Email for queries:
                  <a href="mailto:vaishnavi.chormale22@pccoepune.org">
                  vaishnavi.chormale22@pccoepune.org
                  </a>
               </p>
               <p><i class="fas fa-phone-alt fa-rotate-90"></i> Phone: <a href="tel:+919552281208">+91 9552281208</a></p>
            </div>
            <div class="organizing-team">
               <h3><i class="fas fa-users"></i> Organizing Team</h3>
               <ul>
                  <li><i class="fas fa-user"></i> Varun Bhilare – TPC</li>
                  <li><i class="fas fa-user"></i> Aayush Bodkhe – General Chair</li>
                  <li><i class="fas fa-user"></i> Abhishek Bichare – Treasurer</li>
               </ul>
            </div>
         </div>
      </div>
	  
      <!-- Login Modal -->
      <div class="login-modal d-none" id="login">
         <div class="login-modal-content">
            <span class="close" onclick="toggleLoginModal()">&times;</span>
            <h2>Register Now</h2>
            <form action="">
               <input type="text" name="name" placeholder="Full Name">
               <input type="text" name="emailAddress" placeholder="Email Address">
               <input type="text" name="contactNumber" placeholder="Contact Number">
               <select name="" id="">
                  <option value="" disabled selected>Select Track</option>
                  <option value="Advanced Machine Learning Techniques and Applications">Advanced Machine Learning Techniques and Applications</option>
                  <option value="AI-Driven Solutions for Sustainable Development">AI-Driven Solutions for Sustainable Development</option>
                  <option value="Domain-Specific AI: Healthcare, Finance, Agriculture, etc.">Domain-Specific AI: Healthcare, Finance, Agriculture, etc.</option>
               </select>
               <button type="submit">Register</button>
            </form>
         </div>
      </div>
      <script src="https://aiml.pccoepune.com/ai-ml-pioneer-summit/assets/script.js"></script>
   </body>
</html>
