<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-left">
      <h4>Choén Food</h4>
      <p>Trải nghiệm gọi món nhanh – chuẩn vị đường phố Việt!</p>
    </div>

    <div class="footer-links">
      <a href="#">Giới thiệu</a>
      <a href="#">Chính sách giao hàng</a>
      <a href="#">Hỗ trợ khách hàng</a>
    </div>

    <div class="footer-social">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-tiktok"></i></a>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 Choén Food. All rights reserved.</p>
  </div>
</footer>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  .site-footer {
    background: linear-gradient(to right, #2c3e50, #2980b9);
    color: #e0e0e0;
    font-size: 14px;
    padding: 24px 20px 12px;
  }

  .footer-container {
    max-width: 1100px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
  }

  .footer-left h4 {
    margin-bottom: 6px;
    color: #ffeb3b;
    font-weight: 600;
  }

  .footer-left p {
    margin: 0;
    opacity: 0.85;
  }

  .footer-links {
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
  }

  .footer-links a {
    color: #e0e0e0;
    text-decoration: none;
    transition: opacity 0.3s;
  }

  .footer-links a:hover {
    opacity: 0.7;
  }

  .footer-social a {
    color: #ffeb3b;
    font-size: 18px;
    margin-left: 10px;
    transition: transform 0.2s;
  }

  .footer-social a:hover {
    transform: scale(1.2);
  }

  .footer-bottom {
    text-align: center;
    margin-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 10px;
    font-size: 13px;
    color: #ccc;
  }

  @media (max-width: 768px) {
    .footer-container {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .footer-social {
      margin-top: 10px;
    }
  }
</style>
