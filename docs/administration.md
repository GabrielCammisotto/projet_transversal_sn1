# Administration

Sign in with an account whose `users.role` is `admin`, then open **admin** in the navigation. To give your own local test account this role, register it first and run the following in the game database with its actual email address:

```sql
UPDATE users SET role = 'admin' WHERE email = 'player@example.test';
```

Reload the page to see the admin link.

## Add a playable difficulty

1. Under **Difficulties**, select **+ Add difficulty**, enter a name and select **Create difficulty**.
2. Under **Words**, select **+ Add word**, enter a word using letters A–Z, choose the new difficulty and select **Add word**. Words of ten letters or fewer fit the database's guess history.
3. Open **Home**. The new card appears once its difficulty has at least one nonblank word. Select **Play** to try it.

**Delete** beside a word removes it from future draws. Removing the last word also hides that difficulty's card. To retire a difficulty and its word list, delete its words first, then the difficulty. Deleting the difficulty alone leaves its words listed as **Unknown difficulty**. New rounds save their own copy of the word, so a player can finish an existing round after its word is removed.

## Adjust a score

Under **Players**, select **Edit** beside the player's email. The field labeled **New points total** opens with the current score, but the server **adds the submitted number**. Replace the prefilled number with the adjustment before selecting **Save points**. For a player on 40 points, enter `5` to reach 45 or `-5` to reach 35. Check the resulting total in **Players** or **ranking**.
