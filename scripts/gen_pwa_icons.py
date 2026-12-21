#!/usr/bin/env python3
"""Generate P2Node PWA icons (192/512 PNG) without GD: pure zlib PNG writer.

Draws an indigo rounded square with a white "network" glyph:
three nodes connected by lines (matches the /network relation graph).
"""
import struct, zlib, os

OUT = os.path.join(os.path.dirname(__file__), "..", "app", "static", "icons")
BG = (99, 102, 241)      # #6366f1
FG = (255, 255, 255)

def png(path, size):
    px = [[(0, 0, 0, 0) for _ in range(size)] for _ in range(size)]
    r = size * 0.22  # corner radius
    cx1, cy1 = size * 0.32, size * 0.36
    cx2, cy2 = size * 0.68, size * 0.36
    cx3, cy3 = size * 0.50, size * 0.68
    node_r = size * 0.075
    lw = max(2.0, size * 0.028)

    def dist(x, y, x0, y0):
        return ((x - x0) ** 2 + (y - y0) ** 2) ** 0.5

    for y in range(size):
        for x in range(size):
            # rounded-rect mask
            rx = min(x, size - 1 - x)
            ry = min(y, size - 1 - y)
            inside = rx > r or ry > r or (rx - r) ** 2 + (ry - r) ** 2 <= r * r
            if not inside:
                continue
            col = BG
            # lines between nodes
            for (x0, y0), (x1, y1) in [((cx1, cy1), (cx2, cy2)), ((cx1, cy1), (cx3, cy3)), ((cx2, cy2), (cx3, cy3))]:
                # point-segment distance
                dx, dy = x1 - x0, y1 - y0
                t = max(0.0, min(1.0, ((x - x0) * dx + (y - y0) * dy) / (dx * dx + dy * dy)))
                pd = dist(x, y, x0 + t * dx, y0 + t * dy)
                if pd <= lw / 2:
                    col = FG
                    break
            # nodes on top
            for (nx, ny) in [(cx1, cy1), (cx2, cy2), (cx3, cy3)]:
                if dist(x, y, nx, ny) <= node_r:
                    col = FG
                    break
            px[y][x] = col + (255,)

    raw = b"".join(b"\x00" + b"".join(struct.pack("4B", *p) for p in row) for row in px)
    def chunk(tag, data):
        c = struct.pack(">I", len(data)) + tag + data
        return c + struct.pack(">I", zlib.crc32(tag + data) & 0xFFFFFFFF)
    ihdr = struct.pack(">IIBBBBB", size, size, 8, 6, 0, 0, 0)
    data = b"\x89PNG\r\n\x1a\n" + chunk(b"IHDR", ihdr) + chunk(b"IDAT", zlib.compress(raw, 9)) + chunk(b"IEND", b"")
    with open(path, "wb") as f:
        f.write(data)
    print("wrote", path, size, "x", size)

os.makedirs(OUT, exist_ok=True)
for s in (192, 512):
    png(os.path.join(OUT, f"p2node-{s}.png"), s)
