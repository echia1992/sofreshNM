<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="http://fonts.cdnfonts.com/css/br-firma" rel="stylesheet" />

    <title>New Order - Sofresh</title>
    <style>
      @media (min-width: 992px) {
        .content {
          margin: auto;
          width: 760px;
        }
      }
      .line {
        border: 1px solid #ebf5eb;
        margin-top: 50px;
      }
      .brn {
        background: #f6f8fa;
        border-radius: 5px;
        padding: 20px;
      }

      @media (min-width: 992px) {
        .price {
          display: flex;
          margin-bottom: 10px;
        }
        .date {
          display: flex;
          margin-top: 20px;
        }
      }

      @media (max-width: 767.98px) {
        .price {
          display: block;
          margin-bottom: 10px;
        }
        .date {
          display: block;
          margin-top: 20px;
        }
      }

      .price h3 {
        font-size: 16px;
        font-weight: 600;
        color: #374935;
        text-transform: uppercase;
        font-family: "BR Firma", sans-serif;
      }

      .total {
        background: #eef4fa;
        padding: 10px;
        margin-top: 20px;
      }

      .total h4 {
        font-size: 14px;
        font-weight: 500;
        color: #374935;
        font-family: "BR Firma", sans-serif;
      }

      .date p {
        font-size: 14px;
        font-weight: 400;
        line-height: 24px;
        margin: 0;
        color: #041d0599;
        font-family: "BR Firma", sans-serif;
      }

      .date h6 {
        font-size: 14px;
        font-weight: 500;
        margin: 0;
        color: #041d05;
        font-family: "BR Firma", sans-serif;
      }

      .total h3 {
        font-size: 16px;
        font-weight: 600;
        color: #339e35;
        font-family: "BR Firma", sans-serif;
      }

      .price p {
        font-size: 12px;
        font-weight: 400;
        color: #374935;
        font-family: "BR Firma", sans-serif;
      }
    </style>
  </head>
  <body bgcolor="#fff" style="margin: 90px 20px">
    <div style="text-align: center">
      <img src="./img/new-order.png" alt="" />
      <h1
        style="
          color: #041d05;
          font-size: 40px;
          font-weight: 600;
          line-height: 44px;
          font-family: 'BR Firma', sans-serif;
        "
      >
        Your order has been received!
      </h1>
    </div>
    <div class="content">
      <div
        style="padding: 60px 30px; margin: 30px 10px; border: 1px solid #ebf5eb"
      >
        <div>
          <p
            style="
              color: #041d05;
              font-size: 16px;
              font-weight: 400;
              line-height: 22px;
              font-family: 'BR Firma', sans-serif;
            "
          >
            Your SoFresh order has been confirmed 👍 <br />
            Your order details are shown below for your reference:
          </p>
        </div>

        <div class="brn" style="margin-top: 50px">
          <p
            style="
              color: #041d05;
              font-size: 16px;
              font-weight: 600;
              line-height: 22px;
              font-family: 'BR Firma', sans-serif;
            "
          >
            Order Details
          </p>
          <div class="total" style="width: 100%">
            @foreach ($order->orderDetails as $orderDetail)
            <div
            style="
              width: 100%;
              display: flex;
              align-items: center;
              justify-content: space-between;
            "
            >
              <h3>{{ $orderDetail->product->name ?? $orderDetail->planType->name  }}</h3>  
              <h3 style="margin-left: auto">X{{ $orderDetail->quantity }}</h3>
              <h3 style="margin-left: auto">₦{{ number_format($orderDetail->total_amount, 2) }}</h3>

            </div>
          @endforeach
            <div
                style="
                  width: 100%;
                  display: flex;
                  align-items: center;
                  justify-content: space-between;
                "
              >
              <h4>Total Amount:</h4>
              <h3 style="margin-left: auto">₦{{ number_format($order->total_amount, 2) }}</h3>
            </div>
            <div
                style="
                  width: 100%;
                  display: flex;
                  align-items: center;
                  justify-content: space-between;
                "
              >
              <h4>Delivery Fee:</h4>
              
                <h3 style="margin-left: auto">₦{{ number_format($order->delivery_fee ?? 0.00, 2) }}</h3>
            </div>
            <div
                style="
                  width: 100%;
                  display: flex;
                  align-items: center;
                  justify-content: space-between;
                "
              >
              <h4>Total:</h4>
              
                <h3 style="margin-left: auto">₦{{ number_format($order->total_amount + $order->delivery_fee, 2) }}</h3>
            </div>
          </div>
          <p style="color: #041D05; font-size: 16px; font-weight: 600; line-height: 22px; font-family: 'BR Firma', sans-serif;">Customer details</p>
          <div class="total">
            <div
                style="
                  width: 100%;
                  display: flex;
                  align-items: center;
                  justify-content: space-between;
                "
              >
              <h4>Email address:</h4>
              
                <h3 style="margin-left: auto">{{ $user->email }}</h3>
            </div>
            <div
                style="
                  width: 100%;
                  display: flex;
                  align-items: center;
                  justify-content: space-between;
                "
              >
              <h4>Phone:</h4>
              
                <h3 style="margin-left: auto">{{ $user->phone_no }}</h3>
            </div>
            {{-- <div
                style="
                  width: 100%;
                  display: flex;
                  align-items: center;
                  justify-content: space-between;
                "
              >
              <h4>Billing Address:</h4>
              
                <h3 style="margin-left: auto">{{ $order->delivery_address ?? ""}}</h3>
            </div> --}}
            <div
                style="
                  width: 100%;
                  display: flex;
                  align-items: center;
                  justify-content: space-between;
                "
              >
              <h4>Name:</h4>
              
                <h3 style="margin-left: auto">{{ $user->name }}</h3>
            </div>
            <div
                style="
                  width: 100%;
                  display: flex;
                  align-items: center;
                  justify-content: space-between;
                "
              >
              <h4>Delivery Address:</h4>
              
                <h3 style="margin-left: auto">{{ $order->delivery_address ?? "N/A" }}</h3>
            </div>
          </div>
        </div>
      </div>
      <div class="date">
        <div style="padding-right: 40px; margin-bottom: 20px">
          <p>
            We encourage you to share your feedback on your experience, feel
            free to reply to this email! 💚
          </p>
          <p>
            You can also send our Online Customer Support a message on
            WhatsApp and we'll be glad to help: 08062868430 <br />
            Thank you!
          </p>
        </div>
      </div>
    </div>
 
    <div align="center">
      <p style="color: #041D05; font-size: 16px; font-weight: 400; line-height: 22px; font-family: 'BR Firma', sans-serif;"><span style="color: #041D0566;">Powered by:</span> SoFresh</p>
      <p style="color: #041D05; font-size: 16px; font-weight: 300; line-height: 22px; font-family: 'BR Firma', sans-serif;">71, Opebi Road, Ikeja, Lagos State</p>
      <p style="color: #339E35; font-size: 14px; font-weight: 500; line-height: 17px; font-family: 'BR Firma', sans-serif;">See More Locations</p>
    </div>
  </body>
  </html>