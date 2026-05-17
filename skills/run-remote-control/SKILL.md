---
name: run-remote-control
description: >
  Run the full automated video production pipeline from a Reel script. Generates the voiceover with ElevenLabs, renders the avatar video with HeyGen, then composes motion graphics and captions with Remotion. Your digital avatar records the video so you never step in front of a camera. Use this skill whenever the user says "run the pipeline", "generate the video", "produce the reel", "run remotion", "make the avatar video", "remote control", or has a finished Reel script and wants the video output. Requires ELEVENLABS_API_KEY and HEYGEN_API_KEY environment variables plus a configured my-video project.
---

# Run / Remote Control

## CRITICAL: Auto-start on load

When this skill triggers, go straight to Step 1. Do not summarise the pipeline.

## Prerequisites

This skill needs:

- `ELEVENLABS_API_KEY` environment variable
- `HEYGEN_API_KEY` environment variable
- Node.js 18+ and the `@heygen/streaming-avatar` or REST-based calls (handled in the generated script)
- A configured `my-video` project at `~/Desktop/my-video/` with `npm run pipeline:claude-routines` available

If any env var is missing, tell the user to run:

```
! export ELEVENLABS_API_KEY=your_key
! export HEYGEN_API_KEY=your_key
```

Then stop until both are set.

If the my-video project is not present at `~/Desktop/my-video/`, tell the user:

> The my-video Remotion project is not configured at ~/Desktop/my-video/. Clone or move it there first, then run this skill again.

Then stop.

## Step 1. Load the script

Check for a Reel script in `~/Desktop/Reels/`. Look for files matching `reel-*.md` sorted by modified time (newest first).

If one is found, show the user:

> Found: [filename] — [hook line extracted from the ## Hook section]
>
> Use this script, or paste a different one?

If none found, say:

> Paste your Reel script, or give me the path to a reel-*.md file from the reels-scripting skill.

Wait. Once you have the script, extract:

- **Hook** (0–3s section)
- **Points** (all body sections)
- **CTA** section
- **Comment trigger word**
- **Duration target**

Assemble the full spoken text in order: Hook → Points → CTA. This is the `voiceover_text`.

## Step 2. Pick the ElevenLabs voice

Read `about-me.md` from the project if it exists. Look for an `elevenlabs_voice_id` field. If found, use it.

If no voice ID is stored, ask:

```json
[
  {
    "question": "Which ElevenLabs voice should I use?",
    "header": "Voice",
    "multiSelect": false,
    "options": [
      {"label": "My cloned voice", "description": "I have a cloned voice in ElevenLabs — I will paste my voice ID"},
      {"label": "Adam", "description": "ElevenLabs default — deep, authoritative. Voice ID: pNInz6obpgDQGcFmaJgB"},
      {"label": "Charlie", "description": "Natural, conversational British English. Voice ID: IKne3meq5aSn9XLyUdCD"},
      {"label": "George", "description": "Warm, confident, great for short-form. Voice ID: JBFqnCBsd6RMkjVDRZzb"}
    ]
  }
]
```

If the user selects "My cloned voice", ask for their voice ID and save it to `about-me.md` as `elevenlabs_voice_id: [id]` so future runs skip this prompt.

## Step 3. Generate the voiceover

Create `~/Desktop/Reels/` if it does not exist. Write a Node.js script at `~/Desktop/Reels/generate-voice.js` that:

1. Reads `voiceover_text` (passed as a JSON argument or hardcoded for this run).
2. POSTs to `https://api.elevenlabs.io/v1/text-to-speech/{voice_id}` with:
   - Header: `xi-api-key: ${process.env.ELEVENLABS_API_KEY}`
   - Body: `{ "text": voiceover_text, "model_id": "eleven_turbo_v2_5", "voice_settings": { "stability": 0.45, "similarity_boost": 0.80, "style": 0.0, "use_speaker_boost": true } }`
3. Streams the response as binary and writes to `~/Desktop/Reels/voice-[slug].mp3`.
4. Logs the output file size and duration estimate (`chars / 15` as a rough seconds proxy).

Run the script. Confirm the MP3 exists and is non-zero before continuing. If the API returns an error (402, 401, 429), surface the message and stop — do not retry silently.

## Step 4. Submit to HeyGen

Write a Node.js script at `~/Desktop/Reels/generate-avatar.js` that:

1. Reads `about-me.md` to find `heygen_avatar_id`. If not present, ask the user for their HeyGen avatar ID and save it.
2. POSTs to `https://api.heygen.com/v2/video/generate` with:
   - Header: `X-Api-Key: ${process.env.HEYGEN_API_KEY}`
   - Body:
     ```json
     {
       "video_inputs": [{
         "character": {
           "type": "avatar",
           "avatar_id": "[heygen_avatar_id]",
           "avatar_style": "normal"
         },
         "voice": {
           "type": "audio",
           "audio_url": "[publicly accessible MP3 URL or base64]"
         },
         "background": {
           "type": "color",
           "value": "#000000"
         }
       }],
       "dimension": { "width": 1080, "height": 1920 },
       "aspect_ratio": null
     }
     ```
   - If audio_url is required and the file is local, fall back to ElevenLabs `voice_id` + `input_text` in the voice block instead of uploading the MP3.
3. Saves the returned `video_id` to `~/Desktop/Reels/heygen-job-[slug].json`.

Run the script. Confirm a `video_id` was returned. If not, surface the API error and stop.

## Step 5. Poll until HeyGen completes

Extend the script or run a polling loop that:

1. GETs `https://api.heygen.com/v1/video_status.get?video_id={video_id}` every 15 seconds.
2. Checks the `status` field: `processing` → keep polling. `completed` → proceed. `failed` → surface the error and stop.
3. Times out after 10 minutes (40 polls). If timeout is hit, tell the user the job is still processing and save the `video_id` so they can resume.
4. On completion, downloads the video URL from `video_url` to `~/Desktop/Reels/avatar-[slug].mp4`.

Confirm file size before continuing.

## Step 6. Run the Remotion pipeline

Change into `~/Desktop/my-video/` and run:

```bash
npm run pipeline:claude-routines -- \
  --script "~/Desktop/Reels/reel-[slug].md" \
  --avatar "~/Desktop/Reels/avatar-[slug].mp4" \
  --voice "~/Desktop/Reels/voice-[slug].mp3" \
  --out "~/Desktop/Reels/output/reel-[slug]-final.mp4"
```

If the `pipeline:claude-routines` script does not accept those flags, run it without flags first and follow any prompts it outputs. Surface any npm errors verbatim — do not interpret them.

Wait for the process to exit. Confirm `reel-[slug]-final.mp4` exists in `~/Desktop/Reels/output/`.

## Step 7. QA check

Play or inspect the final video:

1. Confirm the output duration is within ±5 seconds of the `Duration target` from Step 1.
2. Confirm the file size is above 1 MB (a silent or corrupt render will be smaller).
3. If the duration is more than 10 seconds over target, flag it:

> Final video is [X]s but the script targeted [Y]s. The voiceover may be running long. Consider trimming the script and re-running from Step 3.

Do not re-run automatically unless the user asks.

## Step 8. Deliver

Output a delivery summary:

```
PIPELINE COMPLETE

Script:    ~/Desktop/Reels/reel-[slug].md
Voice:     ~/Desktop/Reels/voice-[slug].mp3
Avatar:    ~/Desktop/Reels/avatar-[slug].mp4
Final:     ~/Desktop/Reels/output/reel-[slug]-final.mp4
Duration:  [X]s (target: [Y]s)

Comment trigger: [WORD]
Caption: [first 100 chars of caption from script file]...
```

Then offer:

> Ready to post. Want me to copy the caption and comment trigger for Instagram, or pass this to the post-scorer to check the hook before it goes live?

## Rules

- Never skip the MP3 existence check after Step 3. A silent video is wasted HeyGen credit.
- Never invent a `video_url` or claim success before the file is confirmed on disk.
- Surface API errors verbatim. Do not reword or soften them.
- If HeyGen returns a `402 Payment Required`, tell the user their HeyGen credits are exhausted and stop.
- Always save `heygen_avatar_id` and `elevenlabs_voice_id` to `about-me.md` after the first run so future runs are one-shot.
- The Remotion step is optional if `my-video` is not configured. Skip Step 6 and deliver the raw avatar MP4 with a note that motion graphics were skipped.
- British English in all output. No em dashes.
- Never expose raw API keys in logs or output files.
