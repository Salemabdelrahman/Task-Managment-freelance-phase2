const http = require("http");

http
  .get("http://localhost:3000/", (res) => {
    console.log("StatusCode:", res.statusCode);
    let data = "";
    res.on("data", (chunk) => (data += chunk));
    res.on("end", () => {
      console.log("Body length:", data.length);
      console.log(data.slice(0, 1000));
    });
  })
  .on("error", (err) => {
    console.error("Request error:", err);
  });
