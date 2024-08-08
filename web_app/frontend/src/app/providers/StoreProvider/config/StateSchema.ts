import { CounterSchema } from "entities/Counter";
import { GameSchema } from "entities/Game/model/types/gameSchema";

export interface StateSchema {
    counter: CounterSchema;
    game: GameSchema;
}
