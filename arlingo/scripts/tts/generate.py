import argparse
import asyncio
import sys

import edge_tts


async def synthesize(text: str, voice: str, out: str) -> None:
    communicate = edge_tts.Communicate(text, voice)
    await communicate.save(out)


def main() -> None:
    parser = argparse.ArgumentParser(description="Generate an MP3 from text using edge-tts.")
    parser.add_argument("--text", required=True, help="Teks yang akan dibacakan.")
    parser.add_argument("--voice", required=True, help="Nama voice edge-tts, mis. id-ID-GadisNeural.")
    parser.add_argument("--out", required=True, help="Path berkas MP3 keluaran.")
    args = parser.parse_args()

    text = args.text.strip()
    if not text:
        print("Teks kosong.", file=sys.stderr)
        sys.exit(1)

    try:
        asyncio.run(synthesize(text, args.voice, args.out))
    except Exception as exc:  # noqa: BLE001 — laporkan semua kegagalan ke Laravel
        print(str(exc), file=sys.stderr)
        sys.exit(1)

    print("OK")


if __name__ == "__main__":
    main()
