# ESP32-LED-Control-via-Web
 turn an LED ON/OFF using a simple web page

## Overview

This project lets you turn an LED ON/OFF using a simple web page hosted on a free PHP web server. The ESP32 connects to Wi-Fi, polls a status file on the server every few seconds, and updates the LED state accordingly.

```
[ Web Browser ] --click ON/OFF--> [ control.php on server ] --writes--> [ status.txt ]
                                                                              |
                                                                        (read every 3s)
                                                                              |
                                                                        [ ESP32 + LED ]
```

## How It Works

1. A PHP page (`control.php`) hosted on a free web server (InfinityFree) displays two buttons: **ON** and **OFF**.
2. When a button is clicked, the PHP script writes `1` (ON) or `0` (OFF) into a plain text file, `status.txt`, on the same server.
3. The ESP32 is programmed to connect to a Wi-Fi network and send an HTTP GET request to `status.txt` every 3 seconds.
4. Based on the value it reads (`1` or `0`), the ESP32 turns its built-in LED ON or OFF using `digitalWrite()`.
5. The result and connection status are printed to the Serial Monitor for debugging.

## Hardware Requirements

- ESP32 development board (any variant with a built-in LED, e.g., ESP32-WROOM-32 DevKit)
- USB cable (for programming and power)
- A computer with Arduino IDE installed
- Wi-Fi network (a mobile hotspot works fine for testing)

## Software Requirements

- [Arduino IDE](https://www.arduino.cc/en/software)
- ESP32 board support package installed in Arduino IDE (Boards Manager → search "esp32")
- Libraries used (built-in with ESP32 board package, no separate install needed):
  - `WiFi.h`
  - `WiFiMulti.h`
  - `HTTPClient.h`

## Project Files

| File | Purpose |
|---|---|
| `LED_Web_Control_ESP32.ino` | Arduino sketch that runs on the ESP32 |
| `control.php` | Web page with ON/OFF buttons, hosted on the server |
| `status.txt` | Plain text file holding the current LED state (`0` or `1`) |

## Setup Instructions

### 1. Server Setup
1. Create a free hosting account at [InfinityFree](https://infinityfree.net) (make sure to use the official site).
2. Create a new website and note your subdomain (e.g., `yourname.42web.io`).
3. Open the File Manager and upload `control.php` and `status.txt` to the `htdocs` folder.
4. Test by opening `http://yourdomain/status.txt` in a browser — it should display a plain `0` with no extra HTML.

### 2. ESP32 Setup
1. Open `LED_Web_Control_ESP32.ino` in Arduino IDE.
2. Update these three lines with your own values:
   ```cpp
   const char* WIFI_SSID     = "your_wifi_name";
   const char* WIFI_PASSWORD = "your_wifi_password";
   const char* STATUS_URL    = "http://yourdomain/status.txt";
   ```
   > **Important:** the URL must include `http://` at the beginning.
3. Connect the ESP32 to your computer via USB.
4. Select the correct Board and Port under the Tools menu.
5. Click Upload.
6. Open the Serial Monitor (baud rate `115200`) to watch the connection and HTTP request logs.

## Usage

1. Open `control.php` in any browser (on any device, anywhere).
2. Click **ON** or **OFF**.
3. Within ~3 seconds, the ESP32 will poll the server and update the LED accordingly.
4. Watch the Serial Monitor for live logs, e.g.:
   ```
   [HTTP] GET... code: 200
   1
   [LED] ON
   ```

## Security Notes

This project is built for **learning and demonstration purposes**. It currently has no authentication:

- Anyone with the `control.php` link can control the LED.
- Traffic is sent over plain HTTP (unencrypted).

For a real-world deployment, consider adding:
- A secret token/password parameter in the URL
- HTTPS instead of HTTP
- Basic authentication on the PHP page

## Troubleshooting

| Problem | Likely Cause |
|---|---|
| Wi-Fi won't connect | ESP32 only supports 2.4GHz networks, not 5GHz |
| HTTP 404 error | Wrong URL, or file not uploaded to the correct folder |
| Connection refused | Missing `http://` prefix in `STATUS_URL` |
| Response is HTML instead of a number | Free host is showing an ad/JavaScript challenge page instead of the raw file — switch hosting provider |
| LED doesn't change but request succeeds | Check Serial Monitor output for the exact value received; confirm `status.txt` updates when you press the button |

## Screenshots to Include

1. **Arduino IDE** <img width="942" height="906" alt="Screenshot 2026-08-23 204152" src="https://github.com/user-attachments/assets/cc54d51e-2ad9-46b3-8658-3e85853b47f6" />

2.  **Web control page** — <img width="999" height="436" alt="Screenshot 2026-08-23 204048" src="https://github.com/user-attachments/assets/75cc85ba-e4a3-456d-ae21-88592d157e3e" />

3. **status.txt in browser** <img width="943" height="958" alt="Screenshot 2026-08-23 203816" src="https://github.com/user-attachments/assets/cd99bb6c-5f4f-4b38-b891-9768ea25394d" />
