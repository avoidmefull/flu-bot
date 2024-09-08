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
}

const initialState: GameState = {
    bird: { position: 50 },
    status: "ready",
    obstacles: [],
    showModal: false,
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
    },
});

export const {
    startGame,
    updateBirdPosition,
    addObstacle,
    openModal,
    closeModal,
} = gameSlice.actions;
export default gameSlice.reducer;
