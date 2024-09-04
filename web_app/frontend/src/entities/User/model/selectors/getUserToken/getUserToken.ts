import { createSelector } from "@reduxjs/toolkit";
import { UserSchema } from "../../types/userSchema";
import { getUser } from "../getUser/getUser";

export const getUserToken = createSelector(
    getUser,
    (userInterface: UserSchema) => userInterface.user.userBaseParametrs.token
);
