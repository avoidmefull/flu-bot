import { createSlice, PayloadAction } from "@reduxjs/toolkit";

interface Bird {
    position: number;
}

interface Obstacle {
    position: number;
    height: number;
}

interface GameState {
    bird: Bird;
    status: "ready" | "playing" | "over";
    obstacles: Obstacle[];
    showModal: boolean;
    score: number;
}

const initialState: GameState = {
    bird: { position: 50 },
    status: "ready",
    obstacles: [],
    showModal: false,
    score: 0,
};

const gameSlice = createSlice({
    name: "game",
    initialState,
    reducers: {
        startGame: (state) => {
            state.status = "playing";
        },
        updateBirdPosition: (state, action: PayloadAction<number>) => {
            state.bird.position = action.payload;
        },
        addObstacle: (state, action: PayloadAction<Obstacle>) => {
            state.obstacles.push(action.payload);
        },
        openModal: (state) => {
            state.showModal = true;
        },
        closeModal: (state) => {
            state.showModal = false;
        },
        increaseScore: (state) => {
            state.score = state.score + 1;
        },
    },
});

export const {
    startGame,
    updateBirdPosition,
    addObstacle,
    openModal,
    closeModal,
    increaseScore,
} = gameSlice.actions;
export default gameSlice.reducer;
