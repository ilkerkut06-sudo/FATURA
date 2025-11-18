from fastapi import FastAPI
from backend.config.database import engine, Base
from backend.routes import log_routes, websocket_routes # Import the new websocket routes

# Create all database tables
Base.metadata.create_all(bind=engine)

app = FastAPI(
    title="LPR Service Platform",
    description="A modular, high-performance LPR, Gate Control, and Site Management platform.",
    version="1.0.0"
)

# Include API and WebSocket routes
app.include_router(log_routes.router, prefix="/api", tags=["logs"])
app.include_router(websocket_routes.router, tags=["websockets"]) # Add the websocket router

@app.get("/")
def read_root():
    return {"message": "Welcome to the LPR Service Platform API"}

# Health check endpoint for the main backend service
@app.get("/health/backend")
def health_check():
    return {"status": "ok"}
