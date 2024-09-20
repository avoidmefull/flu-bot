import { configureStore } from "@reduxjs/toolkit";
import gameReducer from "entities/Game/model/slice/gameSlice";
import { userReducer } from "entities/User";
import { StateSchema } from "./StateSchema";

export function createReduxStore(initialState?: StateSchema) {
    return configureStore<StateSchema>({
        reducer: {
            game: gameReducer,
            user: userReducer,
        },
        devTools: __IS_DEV__,
        preloadedState: initialState,
    });
}
