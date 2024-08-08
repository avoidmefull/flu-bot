import { StateSchema } from 'app/providers/StoreProvider';

export const getBirdPosition = (state: StateSchema) => state.game.bird.position; 