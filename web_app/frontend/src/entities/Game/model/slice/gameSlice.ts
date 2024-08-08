import { createSlice, PayloadAction } from '@reduxjs/toolkit';

interface Bird {
  position: number;
}

interface Obstacle {
  position: number;
  height: number;
}

interface GameState {
    bird: Bird;
    status: 'ready' | 'playing' | 'over';
    obstacles: Obstacle[];
  }
  
  const initialState: GameState = {
    bird: { position: 50 },
    status: 'ready',
    obstacles: [],
  };
  
  const gameSlice = createSlice({
    name: 'game',
    initialState,
    reducers: {
      startGame: (state) => {
        state.status = 'playing';
      },
      updateBirdPosition: (state, action: PayloadAction<number>) => {
        state.bird.position = action.payload;
      },
      addObstacle: (state, action: PayloadAction<Obstacle>) => {
        state.obstacles.push(action.payload);
      },
    },
  });
  
  export const { startGame, updateBirdPosition, addObstacle } = gameSlice.actions;
  export default gameSlice.reducer; // Ensure this is a default export