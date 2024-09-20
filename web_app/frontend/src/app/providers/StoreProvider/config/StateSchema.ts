import { GameSchema } from "entities/Game/model/types/gameSchema";
import { UserSchema } from "entities/User";

export interface StateSchema {
    game: GameSchema;
    user: UserSchema;
}
