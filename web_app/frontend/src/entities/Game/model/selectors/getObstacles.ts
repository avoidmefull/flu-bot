import { StateSchema } from "app/providers/StoreProvider";
import { Obstacle } from "../types/gameSchema";

export const getObstacles = (state: StateSchema): Obstacle[] =>
  state.game.obstacles;
