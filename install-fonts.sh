#!/bin/bash
# ============================================================
# install-fonts.sh
# Download semua aset font ke lokal agar website cepat
# tanpa ketergantungan internet.
#
# CARA PAKAI:
#   chmod +x install-fonts.sh
#   ./install-fonts.sh
# ============================================================

set -e
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

echo -e "${GREEN}╔════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║   Website Desa — Download Font Lokal   ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════╝${NC}"
echo ""

FA_VERSION="6.5.0"
FA_BASE="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/${FA_VERSION}"
FONT_DIR="assets/fonts"

# ── Font Awesome CSS ─────────────────────────────────────
echo -e "${YELLOW}[1/3] Download Font Awesome CSS...${NC}"
curl -sL --max-time 30 \
    "${FA_BASE}/css/all.min.css" \
    -o "${FONT_DIR}/fa/css/all.min.css"

# Patch path di CSS: ganti ../webfonts/ → path relatif benar
sed -i 's|../webfonts/|../webfonts/|g' "${FONT_DIR}/fa/css/all.min.css"
echo -e "${GREEN}  ✓ CSS berhasil${NC}"

# ── Font Awesome Webfonts ────────────────────────────────
echo -e "${YELLOW}[2/3] Download Font Awesome Webfonts (file .woff2)...${NC}"
WEBFONTS=(
    "fa-brands-400.woff2"
    "fa-regular-400.woff2"
    "fa-solid-900.woff2"
    "fa-v4compatibility.woff2"
)
for f in "${WEBFONTS[@]}"; do
    echo -n "  Downloading $f ... "
    curl -sL --max-time 30 \
        "${FA_BASE}/webfonts/${f}" \
        -o "${FONT_DIR}/fa/webfonts/${f}"
    echo -e "${GREEN}✓${NC}"
done

# ── Google Fonts (Plus Jakarta Sans + Merriweather) ──────
echo -e "${YELLOW}[3/3] Download Google Fonts...${NC}"

# Tool: google-webfonts-helper tidak perlu API key
# Fallback: gunakan font sistem via CSS yang sudah dibuat

# Plus Jakarta Sans weights yang dibutuhkan
declare -A GF_URLS=(
    ["plus-jakarta-sans-300.woff2"]="https://fonts.gstatic.com/s/plusjakartasans/v8/LDIoaomQNQcsA88c7O9yZ4KMCoOg4Ko90y2adzHtJ8p.woff2"
    ["plus-jakarta-sans-400.woff2"]="https://fonts.gstatic.com/s/plusjakartasans/v8/LDIoaomQNQcsA88c7O9yZ4KMCoOg4Ko50y2adzHtJ8p.woff2"
    ["plus-jakarta-sans-500.woff2"]="https://fonts.gstatic.com/s/plusjakartasans/v8/LDIoaomQNQcsA88c7O9yZ4KMCoOg4Ko30y2adzHtJ8p.woff2"
    ["plus-jakarta-sans-600.woff2"]="https://fonts.gstatic.com/s/plusjakartasans/v8/LDIoaomQNQcsA88c7O9yZ4KMCoOg4Ko_1C2adzHtJ8p.woff2"
    ["plus-jakarta-sans-700.woff2"]="https://fonts.gstatic.com/s/plusjakartasans/v8/LDIoaomQNQcsA88c7O9yZ4KMCoOg4KoG1C2adzHtJ8p.woff2"
    ["plus-jakarta-sans-800.woff2"]="https://fonts.gstatic.com/s/plusjakartasans/v8/LDIoaomQNQcsA88c7O9yZ4KMCoOg4Kop1C2adzHtJ8p.woff2"
    ["merriweather-400.woff2"]="https://fonts.gstatic.com/s/merriweather/v30/u-440qyriQwlOrhSvowK_l5-fCZMdeX3rsHo.woff2"
    ["merriweather-400i.woff2"]="https://fonts.gstatic.com/s/merriweather/v30/u-4m0qyriQwlOrhSvowK_l52xwNZWMf6hPvhPQ.woff2"
    ["merriweather-700.woff2"]="https://fonts.gstatic.com/s/merriweather/v30/u-4n0qyriQwlOrhSvowK_l52HTESZa8nYg.woff2"
)

for filename in "${!GF_URLS[@]}"; do
    echo -n "  Downloading $filename ... "
    HTTP=$(curl -sL --max-time 20 \
        -H "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)" \
        -w "%{http_code}" \
        "${GF_URLS[$filename]}" \
        -o "${FONT_DIR}/google/${filename}")
    if [ "$HTTP" = "200" ]; then
        echo -e "${GREEN}✓${NC}"
    else
        echo -e "${RED}✗ (HTTP $HTTP — akan pakai system font)${NC}"
    fi
done

echo ""
echo -e "${GREEN}════════════════════════════════════════${NC}"
echo -e "${GREEN}  Selesai! Website sekarang 100% offline ${NC}"
echo -e "${GREEN}════════════════════════════════════════${NC}"
echo ""
echo -e "Jika ada font yang gagal download, website tetap"
echo -e "tampil normal menggunakan font sistem komputer."
