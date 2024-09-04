import { CounterSchema } from "entities/Counter";
import { GameSchema } from "entities/Game/model/types/gameSchema";
import { UserSchema } from "entities/User";

export interface StateSchema {
    counter: CounterSchema;
    game: GameSchema;
    user: UserSchema;
}
