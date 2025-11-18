from fastapi import FastAPI, HTTPException
import uvicorn
import random

app = FastAPI(
    title="Gate Controller Service",
    description="Simulates a hardware gate controller (e.g., NodeMCU).",
    version="1.0.0"
)

@app.get("/open")
def open_gate():
    """Simulates opening the gate."""
    print("Received 'open' command.")
    if random.random() > 0.1: # 90% success rate
        return {"status": "success", "message": "Gate is opening."}
    else:
        raise HTTPException(status_code=500, detail="Gate controller failed to respond.")

@app.get("/close")
def close_gate():
    """Simulates closing the gate."""
    print("Received 'close' command.")
    return {"status": "success", "message": "Gate is closing."}

@app.get("/health/gate")
def health_check():
    """Health check endpoint for the gate controller."""
    return {"status": "ok"}

if __name__ == "__main__":
    # Note: Running this directly is for development.
    # In production, you'd use a process manager like Gunicorn or Uvicorn directly.
    uvicorn.run(app, host="0.0.0.0", port=8001)
