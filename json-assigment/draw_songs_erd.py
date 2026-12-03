"""Render the conceptual Chen ERD for songs.json as a PNG."""
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont


SCALE = 2
image = Image.new("RGB", (1800 * SCALE, 1080 * SCALE), "white")
draw = ImageDraw.Draw(image)
INK = "#203247"
BLUE = "#edf4fc"


def font(size, bold=False):
    name = "arialbd.ttf" if bold else "arial.ttf"
    return ImageFont.truetype(str(Path("C:/Windows/Fonts") / name), size * SCALE)


def line(points, width=2):
    draw.line([(int(x * SCALE), int(y * SCALE)) for x, y in points], fill=INK, width=width * SCALE)


def text(x, y, label, size=25, bold=False, underline=False):
    f = font(size, bold)
    draw.text((x * SCALE, y * SCALE), label, font=f, fill=INK, anchor="mm")
    if underline:
        length = draw.textlength(label, font=f) / SCALE
        line([(x - length / 2, y + size * .57), (x + length / 2, y + size * .57)])


def entity(x, y, label):
    draw.rectangle(((x - 110) * SCALE, (y - 45) * SCALE, (x + 110) * SCALE, (y + 45) * SCALE), fill=BLUE, outline=INK, width=3 * SCALE)
    text(x, y, label, 29, True)


def attribute(x, y, label, key=False):
    draw.ellipse(((x - 112) * SCALE, (y - 39) * SCALE, (x + 112) * SCALE, (y + 39) * SCALE), fill="white", outline=INK, width=2 * SCALE)
    text(x, y, label, 24, underline=key)


def relationship(x, y, label):
    points = [(x - 125, y), (x, y - 73), (x + 125, y), (x, y + 73)]
    draw.polygon([(a * SCALE, b * SCALE) for a, b in points], fill="#fff5e8", outline=INK, width=3 * SCALE)
    text(x, y, label, 24)


# Connectors meet the boundaries of entities, diamonds, and attribute ovals.
line([(360, 510), (495, 510)])
line([(745, 510), (790, 510)])
line([(1010, 510), (1055, 510)])
line([(1305, 510), (1440, 510)])
line([(250, 465), (250, 329)])
line([(900, 465), (900, 309)])
line([(1550, 465), (1550, 329)])
line([(848, 555), (735, 676)])
line([(951, 555), (1062, 676)])

entity(250, 510, "ARTIST")
entity(900, 510, "SONG")
entity(1550, 510, "GENRE")
relationship(620, 510, "PERFORMS")
relationship(1180, 510, "HAS GENRE")
attribute(250, 290, "name", key=True)
attribute(900, 270, "song_id", key=True)
attribute(1550, 290, "name", key=True)
attribute(710, 710, "title")
attribute(1090, 710, "year")

# Chen arrow convention: the arrow points to the entity on the "one" side.
# Unarrowed relationship edges represent "many".
line([(379, 499), (362, 510), (379, 521)], width=3)

output = Path(__file__).with_name("songs-erd.png")
image = image.crop(tuple(value * SCALE for value in (95, 190, 1705, 790)))
image.save(output, optimize=True)
print(output)
