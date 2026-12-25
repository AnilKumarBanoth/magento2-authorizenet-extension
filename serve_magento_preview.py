import os
import json
from http.server import HTTPServer, SimpleHTTPRequestHandler
import urllib.parse

PORT = 8096

ADMIN_CONFIG = {
    "active": "1",
    "title": "Credit Card (Authorize.Net)",
    "environment": "sandbox",
    "api_login_id": "5Kp6uVGG875",
    "transaction_key": "54955ndre8ugr625",
    "payment_action": "authorize_capture",
    "order_status": "processing",
    "cctypes": ["VI", "MC", "AE", "DI"],
    "debug": "1"
}

def render_checkout_page():
    return f"""<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout – Magento 2 (Anilkumar_Authorizenet)</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap">
  <style>
    * {{ box-sizing: border-box; }}
    body {{
      font-family: 'Open Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif;
      margin: 0;
      background: #fdfdfd;
      color: #333;
    }}
    .top-nav {{
      background: #1979c3;
      color: #fff;
      padding: 12px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }}
    .brand {{
      font-size: 20px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }}
    .nav-links a {{
      color: #fff;
      text-decoration: none;
      margin-left: 18px;
      font-size: 13px;
      padding: 5px 12px;
      border-radius: 4px;
      background: rgba(255,255,255,0.15);
    }}
    .nav-links a.active {{
      background: #fff;
      color: #1979c3;
      font-weight: 600;
    }}
    .checkout-container {{
      max-width: 1100px;
      margin: 40px auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 40px;
    }}
    @media (max-width: 850px) {{
      .checkout-container {{ grid-template-columns: 1fr; }}
    }}
    .step-title {{
      font-size: 22px;
      font-weight: 300;
      color: #222;
      border-bottom: 1px solid #e1e1e1;
      padding-bottom: 12px;
      margin-bottom: 24px;
    }}
    .payment-group {{
      border: 1px solid #e3e3e3;
      border-radius: 6px;
      background: #fff;
      margin-bottom: 20px;
      overflow: hidden;
    }}
    .payment-method-header {{
      padding: 16px 20px;
      background: #f9f9f9;
      display: flex;
      align-items: center;
      cursor: pointer;
      border-bottom: 1px solid #e3e3e3;
    }}
    .payment-method-header input[type="radio"] {{
      margin-right: 12px;
      accent-color: #1979c3;
      width: 18px;
      height: 18px;
    }}
    .payment-title {{
      font-size: 16px;
      font-weight: 600;
      color: #1979c3;
    }}
    .sandbox-badge {{
      margin-left: 12px;
      font-size: 11px;
      background: #e0f2fe;
      color: #0284c7;
      padding: 3px 8px;
      border-radius: 4px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }}
    .payment-method-content {{
      padding: 24px 20px;
    }}
    .form-group {{
      margin-bottom: 18px;
    }}
    .form-group label {{
      display: block;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 6px;
      color: #444;
    }}
    .form-control {{
      width: 100%;
      padding: 10px 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
      transition: border-color 0.2s;
    }}
    .form-control:focus {{
      border-color: #1979c3;
      outline: none;
      box-shadow: 0 0 5px rgba(25,121,195,0.25);
    }}
    .form-row {{
      display: flex;
      gap: 16px;
    }}
    .form-row .form-group {{
      flex: 1;
    }}
    .card-icons {{
      display: flex;
      gap: 8px;
      margin-top: 6px;
    }}
    .card-badge {{
      padding: 4px 8px;
      border: 1px solid #ddd;
      border-radius: 3px;
      font-size: 11px;
      font-weight: 700;
      color: #555;
      background: #fafafa;
    }}
    .card-badge.active {{
      border-color: #1979c3;
      color: #1979c3;
      background: #eef6fc;
    }}
    .btn-place-order {{
      background: #006bb4;
      color: #fff;
      border: none;
      padding: 14px 28px;
      font-size: 16px;
      font-weight: 700;
      border-radius: 4px;
      cursor: pointer;
      transition: background 0.2s;
      width: 100%;
      margin-top: 10px;
    }}
    .btn-place-order:hover {{
      background: #005a96;
    }}
    .order-summary {{
      background: #f8f8f8;
      border: 1px solid #e5e5e5;
      border-radius: 6px;
      padding: 24px;
      height: fit-content;
    }}
    .summary-title {{
      font-size: 18px;
      font-weight: 600;
      margin-top: 0;
      border-bottom: 1px solid #ddd;
      padding-bottom: 12px;
    }}
    .summary-row {{
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      font-size: 14px;
      color: #555;
    }}
    .summary-total {{
      display: flex;
      justify-content: space-between;
      margin-top: 18px;
      padding-top: 14px;
      border-top: 2px solid #ddd;
      font-size: 18px;
      font-weight: 700;
      color: #222;
    }}
    .alert-success {{
      display: none;
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
      padding: 16px;
      border-radius: 4px;
      margin-bottom: 20px;
    }}
    .alert-success h3 {{
      margin: 0 0 6px;
      font-size: 18px;
    }}
    .gateway-log-box {{
      margin-top: 20px;
      background: #222;
      color: #a6e22e;
      padding: 14px;
      border-radius: 4px;
      font-family: monospace;
      font-size: 12px;
      max-height: 200px;
      overflow-y: auto;
      display: none;
    }}
  </style>
</head>
<body>
  <nav class="top-nav">
    <div class="brand">Luma &bull; Magento 2 Store</div>
    <div class="nav-links">
      <a href="/" class="active">Checkout (Front-end)</a>
      <a href="/admin">Admin Configuration (Back-end)</a>
    </div>
  </nav>

  <main class="checkout-container">
    <div>
      <div class="step-title">Payment Method</div>

      <div id="successBox" class="alert-success">
        <h3>Order #000000001 Placed Successfully!</h3>
        <p>Thank you for your purchase. Transaction processed via <strong>Authorize.Net (Anilkumar_Authorizenet)</strong>.</p>
        <div id="txnDetails" style="font-size: 13px; color: #0b3d16;"></div>
      </div>

      <div class="payment-group" id="paymentFormGroup">
        <div class="payment-method-header">
          <input type="radio" id="authorizenet" name="payment_method" checked>
          <label for="authorizenet" class="payment-title">{ADMIN_CONFIG['title']}</label>
          <span class="sandbox-badge">Sandbox Mode</span>
        </div>

        <div class="payment-method-content">
          <div class="form-group">
            <label>Accepted Credit Cards</label>
            <div class="card-icons">
              <span class="card-badge active" id="badgeVisa">Visa</span>
              <span class="card-badge active" id="badgeMc">MasterCard</span>
              <span class="card-badge active" id="badgeAmex">Amex</span>
              <span class="card-badge active" id="badgeDisc">Discover</span>
            </div>
          </div>

          <div class="form-group">
            <label for="ccNumber">Credit Card Number *</label>
            <input type="text" id="ccNumber" class="form-control" placeholder="4007 0000 0002 7" value="4007000000027" maxlength="19">
            <small style="color: #777;">Default Authorize.Net Sandbox test card prefilled.</small>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="expMonth">Expiration Month *</label>
              <select id="expMonth" class="form-control">
                <option value="01">01 - January</option>
                <option value="02">02 - February</option>
                <option value="03">03 - March</option>
                <option value="04">04 - April</option>
                <option value="05">05 - May</option>
                <option value="06">06 - June</option>
                <option value="07">07 - July</option>
                <option value="08">08 - August</option>
                <option value="09">09 - September</option>
                <option value="10">10 - October</option>
                <option value="11">11 - November</option>
                <option value="12" selected>12 - December</option>
              </select>
            </div>
            <div class="form-group">
              <label for="expYear">Expiration Year *</label>
              <select id="expYear" class="form-control">
                <option value="2026">2026</option>
                <option value="2027">2027</option>
                <option value="2028" selected>2028</option>
                <option value="2029">2029</option>
                <option value="2030">2030</option>
              </select>
            </div>
            <div class="form-group">
              <label for="cvv">Card Verification Number (CVV) *</label>
              <input type="password" id="cvv" class="form-control" value="123" maxlength="4">
            </div>
          </div>

          <button type="button" class="btn-place-order" id="btnPlaceOrder" onclick="processOrder()">
            Place Order ($125.00)
          </button>

          <div class="gateway-log-box" id="gatewayLogs"></div>
        </div>
      </div>
    </div>

    <aside class="order-summary">
      <h2 class="summary-title">Order Summary</h2>
      <div class="summary-row">
        <span>Cart Subtotal</span>
        <span>$120.00</span>
      </div>
      <div class="summary-row">
        <span>Shipping (Standard)</span>
        <span>$5.00</span>
      </div>
      <div class="summary-row">
        <span>Tax (0%)</span>
        <span>$0.00</span>
      </div>
      <div class="summary-total">
        <span>Order Total</span>
        <span>$125.00</span>
      </div>
      <div style="margin-top: 20px; font-size: 12px; color: #777; line-height: 1.5;">
        <strong>Extension:</strong> Anilkumar_Authorizenet<br>
        <strong>Gateway:</strong> Authorize.Net API<br>
        <strong>Handler:</strong> Magento\Payment\Model\Method\Adapter
      </div>
    </aside>
  </main>

  <script>
    function processOrder() {{
      var btn = document.getElementById('btnPlaceOrder');
      var logs = document.getElementById('gatewayLogs');
      var successBox = document.getElementById('successBox');
      var txnDetails = document.getElementById('txnDetails');
      
      btn.innerText = 'Processing Gateway Transaction...';
      btn.disabled = true;
      logs.style.display = 'block';
      logs.innerHTML = '>> [AuthorizeCommand] Initiating transfer to https://apitest.authorize.net/xml/v1/request.api...\\n' +
                       '>> [Client] Masking sensitive payload (Card: XXXX-0027, CVV: XXX)...\\n';

      fetch('/api/process-payment', {{
        method: 'POST',
        headers: {{ 'Content-Type': 'application/json' }},
        body: JSON.stringify({{
          amount: '125.00',
          cc_number: document.getElementById('ccNumber').value,
          exp_month: document.getElementById('expMonth').value,
          exp_year: document.getElementById('expYear').value,
          cvv: document.getElementById('cvv').value
        }})
      }})
      .then(function(res) {{ return res.json(); }})
      .then(function(data) {{
        logs.innerHTML += '>> [Client] HTTP 200 OK received from gateway\\n' +
                          '>> [ResponseValidator] resultCode: Ok, responseCode: 1 (Approved)\\n' +
                          '>> [ResponseHandler] Captured Transaction ID: ' + data.transId + ', Auth Code: ' + data.authCode + '\\n' +
                          '>> [Order] Order #000000001 status changed to processing.';
        
        btn.innerText = 'Order Placed';
        successBox.style.display = 'block';
        txnDetails.innerHTML = '<strong>Transaction ID:</strong> ' + data.transId + ' | <strong>Auth Code:</strong> ' + data.authCode + ' | <strong>Amount:</strong> $125.00 USD';
        document.getElementById('paymentFormGroup').style.opacity = '0.7';
      }});
    }}
  </script>
</body>
</html>
"""

def render_admin_page():
    return f"""<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Stores > Configuration > Payment Methods – Magento 2 Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap">
  <style>
    * {{ box-sizing: border-box; }}
    body {{
      font-family: 'Open Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif;
      margin: 0;
      background: #f5f5f5;
      color: #333;
    }}
    .admin-header {{
      background: #303030;
      color: #fff;
      padding: 14px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }}
    .admin-header h1 {{
      font-size: 16px;
      margin: 0;
      font-weight: 600;
    }}
    .admin-nav-links a {{
      color: #ddd;
      text-decoration: none;
      margin-left: 16px;
      font-size: 13px;
      padding: 6px 12px;
      border-radius: 3px;
      background: #444;
    }}
    .admin-nav-links a.active {{
      background: #eb5202;
      color: #fff;
      font-weight: 600;
    }}
    .admin-container {{
      max-width: 1000px;
      margin: 30px auto;
      padding: 0 20px;
    }}
    .page-title {{
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
    }}
    .page-title h2 {{
      font-size: 24px;
      font-weight: 300;
      margin: 0;
    }}
    .btn-save {{
      background: #eb5202;
      color: #fff;
      border: none;
      padding: 10px 22px;
      font-size: 14px;
      font-weight: 600;
      border-radius: 3px;
      cursor: pointer;
    }}
    .section-card {{
      background: #fff;
      border: 1px solid #d6d6d6;
      border-radius: 4px;
      margin-bottom: 24px;
    }}
    .section-card-header {{
      padding: 16px 20px;
      background: #f8f8f8;
      border-bottom: 1px solid #d6d6d6;
      font-size: 16px;
      font-weight: 600;
      color: #222;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }}
    .section-card-body {{
      padding: 24px 20px;
    }}
    .config-field {{
      display: grid;
      grid-template-columns: 240px 1fr;
      gap: 20px;
      margin-bottom: 18px;
      align-items: center;
    }}
    .config-field label {{
      font-size: 13px;
      font-weight: 600;
      color: #333;
    }}
    .config-field .field-input {{
      max-width: 450px;
    }}
    .form-control {{
      width: 100%;
      padding: 8px 12px;
      border: 1px solid #adadad;
      border-radius: 3px;
      font-size: 13px;
    }}
    .comment {{
      font-size: 11px;
      color: #777;
      margin-top: 4px;
    }}
  </style>
</head>
<body>
  <header class="admin-header">
    <h1>Magento 2 Admin Panel &bull; Configuration</h1>
    <div class="admin-nav-links">
      <a href="/">Checkout (Front-end)</a>
      <a href="/admin" class="active">Admin Configuration (Back-end)</a>
    </div>
  </header>

  <main class="admin-container">
    <div class="page-title">
      <h2>Sales > Payment Methods > Authorize.Net (by Anil Kumar)</h2>
      <button class="btn-save" onclick="alert('Configuration saved successfully!')">Save Config</button>
    </div>

    <div class="section-card">
      <div class="section-card-header">
        <span>Anilkumar_Authorizenet Module Settings</span>
        <span style="font-size: 12px; font-weight: normal; color: #2e7d32;">● Module Active</span>
      </div>
      <div class="section-card-body">
        <div class="config-field">
          <label>Enabled</label>
          <div class="field-input">
            <select class="form-control">
              <option selected>Yes</option>
              <option>No</option>
            </select>
          </div>
        </div>

        <div class="config-field">
          <label>Title</label>
          <div class="field-input">
            <input type="text" class="form-control" value="{ADMIN_CONFIG['title']}">
          </div>
        </div>

        <div class="config-field">
          <label>Environment</label>
          <div class="field-input">
            <select class="form-control">
              <option selected>Sandbox (Testing)</option>
              <option>Production (Live)</option>
            </select>
          </div>
        </div>

        <div class="config-field">
          <label>API Login ID</label>
          <div class="field-input">
            <input type="text" class="form-control" value="{ADMIN_CONFIG['api_login_id']}">
            <div class="comment">From Authorize.Net Merchant Interface under Account > API Credentials &amp; Keys.</div>
          </div>
        </div>

        <div class="config-field">
          <label>Transaction Key</label>
          <div class="field-input">
            <input type="password" class="form-control" value="{ADMIN_CONFIG['transaction_key']}">
          </div>
        </div>

        <div class="config-field">
          <label>Payment Action</label>
          <div class="field-input">
            <select class="form-control">
              <option selected>Authorize and Capture (Sale)</option>
              <option>Authorize Only</option>
            </select>
          </div>
        </div>

        <div class="config-field">
          <label>New Order Status</label>
          <div class="field-input">
            <select class="form-control">
              <option selected>Processing</option>
              <option>Suspected Fraud</option>
              <option>Pending</option>
            </select>
          </div>
        </div>

        <div class="config-field">
          <label>Debug Mode</label>
          <div class="field-input">
            <select class="form-control">
              <option selected>Yes</option>
              <option>No</option>
            </select>
            <div class="comment">Logs request and response data to var/log/authorizenet.log.</div>
          </div>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
"""

class RequestHandler(SimpleHTTPRequestHandler):
    def do_GET(self):
        parsed = urllib.parse.urlparse(self.path)
        path = parsed.path

        if path == "/":
            html = render_checkout_page()
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(html.encode("utf-8"))
            return

        if path == "/admin":
            html = render_admin_page()
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(html.encode("utf-8"))
            return

        self.send_response(302)
        self.send_header("Location", "/")
        self.end_headers()

    def do_POST(self):
        parsed = urllib.parse.urlparse(self.path)
        if parsed.path == "/api/process-payment":
            content_length = int(self.headers.get('Content-Length', 0))
            body = self.rfile.read(content_length).decode('utf-8') if content_length > 0 else "{}"
            data = json.loads(body)

            import random
            trans_id = str(random.randint(60000000000, 69999999999))
            auth_code = str(random.randint(100000, 999999))

            response_data = {
                "status": "success",
                "transId": trans_id,
                "authCode": auth_code,
                "amount": data.get("amount", "125.00"),
                "resultCode": "Ok",
                "responseCode": "1"
            }

            self.send_response(200)
            self.send_header("Content-Type", "application/json")
            self.end_headers()
            self.wfile.write(json.dumps(response_data).encode("utf-8"))
            return

if __name__ == '__main__':
    server = HTTPServer(('127.0.0.1', PORT), RequestHandler)
    print(f"Magento 2 Extension Preview Server running at http://127.0.0.1:{PORT}")
    server.serve_forever()
