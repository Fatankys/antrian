#!/bin/bash

# Script untuk capture network traffic dengan Wireshark

echo "Hospital Queue System - Network Capture Tool"
echo "=========================================="

INTERFACE="${1:-eth0}"
OUTPUT_FILE="${2:-capture_$(date +%Y%m%d_%H%M%S).pcap}"
FILTER="${3:-tcp port 80 or tcp port 443 or tcp port 3306}"

echo "Configuration:"
echo "- Interface: $INTERFACE"
echo "- Output: $OUTPUT_FILE"
echo "- Filter: $FILTER"
echo ""

echo "[*] Starting packet capture..."
echo "[*] Press Ctrl+C to stop capture"

if [ "$EUID" -ne 0 ]; then 
   sudo tshark -i $INTERFACE -f "$FILTER" -w $OUTPUT_FILE
else
   tshark -i $INTERFACE -f "$FILTER" -w $OUTPUT_FILE
fi

echo ""
echo "[+] Capture saved to: $OUTPUT_FILE"
echo ""

# Analysis options
echo "Analyze captured traffic:"
echo "  tshark -r $OUTPUT_FILE                 # View all packets"
echo "  tshark -r $OUTPUT_FILE -Y 'http'       # Filter HTTP only"
echo "  tshark -r $OUTPUT_FILE -Y 'mysql'      # Filter MySQL only"
echo "  tshark -r $OUTPUT_FILE -T fields -e ip.src -e ip.dst -e tcp.srcport -e tcp.dstport"
echo "  wireshark $OUTPUT_FILE                 # Open in GUI"
echo ""
