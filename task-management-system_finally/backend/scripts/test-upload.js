const fs = require("fs");
const fetch = require("node-fetch");
const FormData = require("form-data");

(async () => {
  try {
    const url = "http://localhost:3001/api/files/upload";
    const form = new FormData();
    // small dummy pptx file (not a real pptx) - create a text file but with .pptx name
    const tmpPath = "./scripts/sample.pptx";
    fs.writeFileSync(tmpPath, "This is a test pptx placeholder");
    form.append("file", fs.createReadStream(tmpPath), {
      filename: "sample.pptx",
    });

    const res = await fetch(url, { method: "POST", body: form });
    const text = await res.text();
    console.log("Status:", res.status);
    console.log("Response:", text);
  } catch (err) {
    console.error("Error calling upload:", err);
  }
})();
