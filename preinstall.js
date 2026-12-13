
const fs = require("fs");
const path = require("path");

const cacheDir = path.join(__dirname, "bootstrap", "cache");

if (fs.existsSync(cacheDir)) {
    for (const file of fs.readdirSync(cacheDir)) {
        if (file.endsWith(".php")) {
            const filePath = path.join(cacheDir, file);
            let content = fs.readFileSync(filePath, "utf8");

            content = content.replaceAll(__dirname, "/app");

            fs.writeFileSync(filePath, content);
        }
    }
}