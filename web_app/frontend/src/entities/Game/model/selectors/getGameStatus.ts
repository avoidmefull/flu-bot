import { StateSchema } from "app/providers/StoreProvider";

export const getGameStatus = (state: StateSchema): string => state.game.status;
