 <style> 
      /* General Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Arial', sans-serif;
  background: #f9f9f9;
  color: #333;
  line-height: 1.6;
}

/* Carousel */
.carousel-img img {
  width: 100%;
  height: 500px;
  object-fit: cover;
  border-radius: 10px;
}

.carousel-text {
  position: absolute;
  bottom: 50px;
  left: 50px;
  color: white;
  text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
}

.carousel-text h1 {
  font-size: 40px;
  margin-top: 10px;
}

/* Section Header */
.section-header p {
  color: #ff6600;
  font-weight: bold;
  text-transform: uppercase;
}

.section-header h2 {
  font-size: 32px;
  margin: 10px 0;
}

/* About Section */
.about img {
  width: 100%;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.about-content ul {
  list-style: none;
  padding-left: 0;
}

.about-content ul li {
  margin: 10px 0;
  font-size: 16px;
}

.about-content ul li i {
  color: #28a745;
  margin-right: 8px;
}

.about-content .btn {
  margin-top: 20px;
}

/* Services */
.service-item {
  background: white;
  border-radius: 10px;
  padding: 30px 20px;
  margin: 10px 0;
  text-align: center;
  transition: transform 0.3s, box-shadow 0.3s;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.service-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 12px rgba(0,0,0,0.15);
}

.service-item i {
  font-size: 40px;
  color: #ff6600;
  margin-bottom: 10px;
}

.service-item h3 {
  font-size: 18px;
  margin-top: 10px;
}

/* Price Cards */
.price-item {
  background: white;
  border-radius: 10px;
  padding: 20px;
  margin: 20px 0;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  transition: transform 0.3s;
}

.price-item:hover {
  transform: translateY(-5px);
}

.price-header h3 {
  font-size: 20px;
  margin-bottom: 10px;
}

.price-header h2 {
  color: #ff6600;
  font-size: 30px;
}

.price-body ul {
  list-style: none;
  padding: 0;
}

.price-body ul li {
  margin: 10px 0;
  font-size: 15px;
}

.price-body ul li i {
  margin-right: 8px;
}

.featured-item {
  border: 2px solid #ff6600;
}

/* Buttons */
.btn-custom {
  background: #ff6600;
  color: white;
  border: none;
  border-radius: 30px;
  padding: 10px 20px;
  font-size: 16px;
  text-decoration: none;
  display: inline-block;
  transition: background 0.3s;
}

.btn-custom:hover {
  background: #e65c00;
  color: white;
}

/* Modal */
.modal-content {
  border-radius: 10px;
}

.modal-header {
  background: #ff6600;
  color: white;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
}

.modal-body input,
.modal-body select,
.modal-body textarea {
  margin: 10px 0;
  border-radius: 5px;
  border: 1px solid #ddd;
  padding: 10px;
  width: 100%;
}

.modal-footer .btn {
  border-radius: 20px;
}
  
    </style>   